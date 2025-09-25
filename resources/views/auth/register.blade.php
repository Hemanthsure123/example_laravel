<!DOCTYPE html>
<html>
<head><title>Register</title></head>
<body>
    <h1>Register</h1>
    @if(session('success')) <p style="color:green">{{ session('success') }}</p> @endif
    @if($errors->any()) <p style="color:red">{{ $errors->first() }}</p> @endif
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label>Name:</label> <input name="name" required><br>
        <label>Email:</label> <input name="email" type="email" required><br>
        <label>Password:</label> <input name="password" type="password" required><br>
        <label>Confirm:</label> <input name="password_confirmation" type="password" required><br>
        <button>Register</button>
    </form>
</body>
</html>