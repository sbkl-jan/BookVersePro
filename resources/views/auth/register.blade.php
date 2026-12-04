
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | BookVerse Pro</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 35px;
            border-radius: 12px;
            width: 350px;
            box-shadow: 0 5px 20px #00000015;
        }
        h2 { text-align: center; color: #312e81; }
        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0 16px;
            box-sizing: border-box;
            border: 1px solid #d1d5db;
            border-radius: 6px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #4338ca;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        a { color: #4338ca; }
        .error { color: #dc2626; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Create Account</h2>
        <p>Join BookVerse Pro and manage your reading journey.</p>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <label>Name</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   placeholder="Enter your name" required>

            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   placeholder="Enter your email" required>

            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Minimum 8 characters" required>

            <label>Confirm Password</label>
            <input type="password" name="password_confirmation"
                   placeholder="Confirm your password" required>

            <button type="submit">Create Account</button>
        </form>

        <p>Already registered? <a href="{{ route('login') }}">Login</a></p>
    </div>
</body>
</html>
