
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'BookVerse Pro')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f8fafc;
            color: #1e293b;
            line-height: 1.6;
        }

        .navbar {
            background: #ffffff;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e2e8f0;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #4338ca;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .nav-links a {
            color: #334155;
            text-decoration: none;
        }

        .nav-links a:hover {
            color: #4338ca;
        }

        .btn {
            background: #4338ca;
            color: white !important;
            padding: 10px 18px;
            border-radius: 7px;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }

        .container {
            width: 86%;
            max-width: 1200px;
            margin: 40px auto;
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
            margin-top: 60px;
        }

        @yield('styles')
    </style>
</head>

<body>

    <nav class="navbar">
        <a href="{{ route('home') }}" class="logo">
            BookVerse Pro
        </a>

        <div class="nav-links">
            <a href="{{ route('home') }}">Home</a>

            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('reading-list.index') }}">My Reading List</a>
                <a href="{{ route('favorites.index') }}">Favorites</a>
                <a href="{{ route('profile.edit') }}">Profile</a>
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}">Admin</a>
                @endif
                <span>{{ auth()->user()->name }}</span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn" type="submit">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}" class="btn">Get Started</a>
            @endauth
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <p>&copy; {{ date('Y') }} BookVerse Pro. Discover your next great read.</p>
    </footer>

</body>
</html>
