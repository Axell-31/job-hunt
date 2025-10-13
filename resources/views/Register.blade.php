<!DOCTYPE html>
<html>
<head>
    <title>Register Form</title>
</head>
<body>
    <h2>Registration Form</h2>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.submit') }}" method="POST">
        @csrf

        <label>Name: </label>
        <input type="text" name="name" value="{{ old('name') }}" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}" required><br><br>

        <label>Age:</label>
        <input type="text" name="age" value="{{ old('age') }}" required><br><br>

        <button type="submit">Register</button>
    </form>
</body>
</html>
