<!DOCTYPE html>
<html>
<head><title>Reset Password</title></head>
<body>
    <h1>Reset Password</h1>
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <label>Email:</label> <input name="email" type="email" value="{{ $email }}" required><br>
        <label>New Password:</label> <input name="password" type="password" required><br>
        <label>Confirm:</label> <input name="password_confirmation" type="password" required><br>
        <button>Reset</button>
    </form>
</body>
</html>