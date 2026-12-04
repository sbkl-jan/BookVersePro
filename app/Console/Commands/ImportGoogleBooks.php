<?php

namespace App\Console\Commands;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Console\Command;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ImportGoogleBooks extends Command
{
    protected $signature = 'books:import-google
        {--limit=500 : Maximum number of API results to process}
        {--per-query=40 : Results requested per API page (maximum 40)}
        {--dry-run : Inspect and validate results without writing records}';

    protected $description = 'Import curated, high-quality book metadata from Google Books';

    private const SUBJECT_QUERIES = [
        'Computer Science and Programming',
        'C++',
        'Java programming',
        'Python programming',
        'JavaScript programming',
        'Web Development',
        'Laravel',
        'PHP programming',
        'React',
        'Data Structures and Algorithms',
        'Artificial Intelligence and Machine Learning',
        'Cybersecurity',
        'Ethical Hacking',
        'Computer Networking',
        'Databases',
        'SQL',
        'MySQL',
        'Software Engineering',
        'System Design',
        'Science',
        'Mathematics',
        'Technology',
        'Business',
        'Entrepreneurship',
        'Finance',
        'Personal Development',
        'Productivity',
        'English Literature',
        'Fiction',
        'Mystery',
        'Fantasy',
        'World Classics',
        'Indian Literature',
    ];

    private array $seenVolumeIds = [];
    private array $seenIsbns = [];

    public function handle(): int
    {
        $limit = max(1, (int) $this->option('limit'));
        $perQuery = min(40, max(1, (int) $this->option('per-query')));
        $dryRun = (bool) $this->option('dry-run');

        $imported = 0;
        $skipped = 0;
        $duplicates = 0;
        $failed = 0;
        $processed = 0;

        $this->info($dryRun ? 'Dry run started.' : 'Google Books import started.');

        foreach (self::SUBJECT_QUERIES as $query) {
            if ($processed >= $limit) {
                break;
            }

            $startIndex = 0;

            while ($processed < $limit) {
                $remaining = $limit - $processed;
                $pageSize = min($perQuery, $remaining);

                $response = $this->fetchPage($query, $startIndex, $pageSize);

                if ($response === null) {
                    $failed++;
                    break;
                }

                $items = $response['items'] ?? [];
                if (! is_array($items) || $items === []) {
                    break;
                }

                foreach ($items as $item) {
                    if ($processed >= $limit) {
                        break;
                    }

                    $processed++;
                    $volume = is_array($item) ? ($item['volumeInfo'] ?? []) : [];
                    $title = trim((string) ($volume['title'] ?? ''));

                    if ($title === '') {
                        $skipped++;
                        continue;
                    }

                    $volumeId = trim((string) ($item['id'] ?? ''));
                    $isbn = $this->extractIsbn($volume['industryIdentifiers'] ?? []);

                    if ($this->isDuplicate($volumeId, $isbn)) {
                        $duplicates++;
                        continue;
                    }

                    if ($dryRun) {
                        $imported++;
                        $this->rememberImported($volumeId, $isbn);
                        continue;
                    }

                    try {
                        DB::transaction(function () use ($item, $volume, $title, $volumeId, $isbn, &$imported, &$failed, $query) {
                            $authorName = $this->firstAuthor($volume['authors'] ?? [], $query);
                            $author = Author::firstOrCreate(
                                ['slug' => $this->uniqueAuthorSlug($authorName)],
                                ['name' => Str::limit($authorName, 150, '')]
                            );

                            $categoryName = $this->categoryName($volume['categories'] ?? [], $query);
                            $category = Category::firstOrCreate(
                                ['slug' => $this->uniqueCategorySlug($categoryName)],
                                ['name' => Str::limit($categoryName, 100, ''), 'description' => null]
                            );

                            $coverImage = $this->downloadCover(
                                $volume['imageLinks']['thumbnail']
                                    ?? $volume['imageLinks']['smallThumbnail']
                                    ?? null
                            );

                            Book::create([
                                'title' => Str::limit($title, 200, ''),
                                'slug' => $this->uniqueBookSlug($title),
                                'google_books_volume_id' => $volumeId !== '' ? $volumeId : null,
                                'isbn' => $isbn,
                                'description' => isset($volume['description']) ? Str::limit(trim((string) $volume['description']), 65535, '') : null,
                                'author_id' => $author->id,
                                'category_id' => $category->id,
                                'published_at' => $this->publicationDate($volume['publishedDate'] ?? null),
                                'publisher' => isset($volume['publisher']) ? Str::limit(trim((string) $volume['publisher']), 255, '') : null,
                                'pages' => isset($volume['pageCount']) && (int) $volume['pageCount'] > 0
                                    ? min(65535, (int) $volume['pageCount'])
                                    : null,
                                'language' => isset($volume['language']) ? Str::limit(strtolower(trim((string) $volume['language'])), 10, '') : null,
                                'cover_image' => $coverImage,
                                'is_active' => true,
                            ]);

                            $imported++;
                            $this->rememberImported($volumeId, $isbn);
                        });
                    } catch (Throwable $exception) {
                        $failed++;
                        $this->error('Failed to import "' . $title . '": ' . $exception->getMessage());
                    }

                    $this->waitForNextRequest();
                }

                $startIndex += $pageSize;

                if ((int) ($response['totalItems'] ?? 0) <= $startIndex) {
                    break;
                }
            }

            $this->waitForNextRequest();
        }

        $this->newLine();
        $this->table(
            ['Metric', 'Count'],
            [
                ['Imported', $dryRun ? 0 : $imported],
                ['Would import (dry run)', $dryRun ? $imported : 0],
                ['Skipped', $skipped],
                ['Duplicates', $duplicates],
                ['Failed', $failed],
                ['Total processed', $processed],
            ]
        );

        return $failed > 0 ? Command::FAILURE : Command::SUCCESS;
    }

    private function fetchPage(string $query, int $startIndex, int $pageSize): ?array
    {
        $parameters = [
            'q' => 'subject:' . $query,
            'startIndex' => $startIndex,
            'maxResults' => $pageSize,
            'printType' => 'books',
            'langRestrict' => 'en',
            'orderBy' => 'relevance',
        ];

        $apiKey = config('googlebooks.api_key');
        if (is_string($apiKey) && $apiKey !== '') {
            $parameters['key'] = $apiKey;
        }

        try {
            $response = $this->googleHttp()->get('https://www.googleapis.com/books/v1/volumes', $parameters);

            if (! $response->successful()) {
                $this->error('Google Books API request failed: HTTP ' . $response->status() . ' for "' . $query . '"');
                return null;
            }

            $json = $response->json();
            return is_array($json) ? $json : null;
        } catch (Throwable $exception) {
            $this->error('Google Books API request failed for "' . $query . '": ' . $exception->getMessage());
            return null;
        }
    }

    private function googleHttp(): PendingRequest
    {
        return Http::timeout((int) config('googlebooks.timeout', 15))
            ->retry(
                (int) config('googlebooks.retries', 3),
                (int) config('googlebooks.retry_delay_ms', 500)
            );
    }

    private function isDuplicate(string $volumeId, ?string $isbn): bool
    {
        if ($volumeId !== '' && in_array($volumeId, $this->seenVolumeIds, true)) {
            return true;
        }

        if ($isbn !== null && in_array($isbn, $this->seenIsbns, true)) {
            return true;
        }

        if ($volumeId !== '' && Book::where('google_books_volume_id', $volumeId)->exists()) {
            return true;
        }

        if ($isbn !== null && Book::where('isbn', $isbn)->exists()) {
            return true;
        }

        return false;
    }

    private function rememberImported(string $volumeId, ?string $isbn): void
    {
        if ($volumeId !== '') {
            $this->seenVolumeIds[] = $volumeId;
        }

        if ($isbn !== null) {
            $this->seenIsbns[] = $isbn;
        }
    }

    private function extractIsbn(array $identifiers): ?string
    {
        $isbn13 = null;
        $isbn10 = null;

        foreach ($identifiers as $identifier) {
            if (! is_array($identifier)) {
                continue;
            }

            $type = strtoupper((string) ($identifier['type'] ?? ''));
            $value = preg_replace('/[^0-9Xx]/', '', (string) ($identifier['identifier'] ?? ''));

            if ($type === 'ISBN_13' && $value !== '') {
                $isbn13 = substr($value, 0, 20);
            } elseif ($type === 'ISBN_10' && $value !== '') {
                $isbn10 = substr($value, 0, 20);
            }
        }

        return $isbn13 ?? $isbn10;
    }

    private function firstAuthor(array $authors, string $query): string
    {
        foreach ($authors as $author) {
            $name = trim((string) $author);
            if ($name !== '') {
                return Str::limit($name, 150, '');
            }
        }

        return 'Unknown Author';
    }

    private function categoryName(array $categories, string $query): string
    {
        foreach ($categories as $category) {
            $name = trim((string) $category);
            if ($name !== '') {
                return Str::limit($name, 100, '');
            }
        }

        return Str::limit($query, 100, '');
    }

    private function uniqueAuthorSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'author';
        $slug = $base;
        $suffix = 2;

        while (Author::where('slug', $slug)->where('name', '!=', $name)->exists()) {
            $slug = $base . '-' . $suffix++;
        }

        return $slug;
    }

    private function uniqueCategorySlug(string $name): string
    {
        $base = Str::slug($name) ?: 'category';
        $slug = $base;
        $suffix = 2;

        while (Category::where('slug', $slug)->where('name', '!=', $name)->exists()) {
            $slug = $base . '-' . $suffix++;
        }

        return $slug;
    }

    private function uniqueBookSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'book';
        $slug = $base;
        $suffix = 2;

        while (Book::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $suffix++;
        }

        return $slug;
    }

    private function publicationDate(?string $date): ?string
    {
        $date = trim((string) $date);
        if ($date === '') {
            return null;
        }

        if (preg_match('/^\d{4}$/', $date)) {
            return $date . '-01-01';
        }

        if (preg_match('/^\d{4}-\d{2}$/', $date)) {
            return $date . '-01';
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return $date;
        }

        return null;
    }

    private function downloadCover(?string $url): ?string
    {
        if (! is_string($url) || $url === '') {
            return null;
        }

        $url = str_starts_with($url, 'http://')
            ? 'https://' . substr($url, 7)
            : $url;

        try {
            $response = $this->googleHttp()->get($url);

            if (! $response->successful()) {
                return null;
            }

            $contentType = strtolower((string) $response->header('Content-Type'));
            $extension = match (true) {
                str_contains($contentType, 'png') => 'png',
                str_contains($contentType, 'webp') => 'webp',
                str_contains($contentType, 'jpeg'), str_contains($contentType, 'jpg') => 'jpg',
                default => null,
            };

            if ($extension === null) {
                return null;
            }

            $body = $response->body();
            if ($body === '') {
                return null;
            }

            $filename = 'book-covers/google-' . Str::lower(Str::random(40)) . '.' . $extension;
            Storage::disk('public')->put($filename, $body);

            return $filename;
        } catch (Throwable) {
            return null;
        }
    }

    private function waitForNextRequest(): void
    {
        $milliseconds = max(0, (int) config('googlebooks.request_delay_ms', 250));
        if ($milliseconds > 0) {
            usleep($milliseconds * 1000);
        }
    }
}
