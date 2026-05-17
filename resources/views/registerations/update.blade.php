<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Update Employee</title>
</head>
<body>
    <div class="container">
        <h1>Update Employee</h1>
        <form action="{{ route('registerations.update', $registeration->id) }}" method="POST">
            @csrf
            @method('PUT')
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="{{ $registeration->name }}" required><br><br>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="{{ $registeration->email }}" required><br><br>

            <label for="phone">Phone:</label>
            <input type="text" id="phone" name="phone" value="{{ $registeration->phone }}" required><br><br>

            <label for="sex">Sex:</label>
            <select id="sex" name="sex" required>
                <option value="male" {{ $registeration->sex == 'male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ $registeration->sex == 'female' ? 'selected' : '' }}>Female</option>
            </select><br><br>

            <label for="address">Address:</label>
            <textarea id="address" name="address" required>{{ $registeration->address }}</textarea><br><br>

            <button type="submit">Update Employee</button>
        </form>
    </div>
</body>
</html>