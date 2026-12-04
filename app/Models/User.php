<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    // User's reviews
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // User's reading library
    public function readingList(): BelongsToMany
    {
        return $this->belongsToMany(Book::class)
            ->withPivot([
                'status',
                'current_page',
                'total_pages',
                'started_at',
                'completed_at',
            ])
            ->withTimestamps();
    }

    // User's favorite books
    public function favoriteBooks(): BelongsToMany
    {
        return $this->belongsToMany(Book::class, 'favorites')
            ->withTimestamps();
    }

    // User's favorite records
    public function favoriteRecords(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }
}
