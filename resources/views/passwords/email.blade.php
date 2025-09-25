<!DOCTYPE html>
<html>
<head><title>Forgot Password</title></head>
<body>
    <h1>Forgot Password</h1>
    @if(session('status')) <p style="color:green">{{ session('status') }}</p> @endif
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <label>Email:</label> <input name="email" type="email" required><br>
        <button>Send Reset Link</button>
    </form>
</body>
</html>