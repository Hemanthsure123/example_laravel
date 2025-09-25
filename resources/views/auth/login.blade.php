<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
    <h1>Login</h1>
    @if(session('error')) <p style="color:red">{{ session('error') }}</p> @endif
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label>Email:</label> <input name="email" type="email" required><br>
        <label>Password:</label> <input name="password" type="password" required><br>
        <button>Login</button>
    </form>
    <a href="{{ route('password.request') }}">Forgot Password?</a>
</body>
</html>