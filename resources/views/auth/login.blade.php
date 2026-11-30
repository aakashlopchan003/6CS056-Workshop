<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    {{-- Paste the same CSS/@vite lines that your other pages use here --}}
</head>
<body>
    <x-navbar />

    <main>
        <h1>Login</h1>

        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <div>
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}">
                @error('email')
                    <p style="color:red">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password">Password</label>
                <input type="password" name="password" id="password">
                @error('password')
                    <p style="color:red">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">Login</button>
        </form>

        <p>No account? <a href="{{ url('/register') }}">Register here</a></p>
    </main>

    <x-footer />
</body>
</html>