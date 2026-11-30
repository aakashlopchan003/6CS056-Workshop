    <h1>Login</h1>

<form method="POST" action="/login">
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

