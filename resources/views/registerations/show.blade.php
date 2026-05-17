<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <h1>Employee Details</h1>
        <p><strong>Name:</strong> {{ $registeration->name }}</p>
        <p><strong>Email:</strong> {{ $registeration->email }}</p>
        <p><strong>Phone:</strong> {{ $registeration->phone }}</p>
        <p><strong>Sex:</strong> {{ $registeration->sex }}</p>
        <p><strong>Address:</strong> {{ $registeration->address }}</p>
        <a href="{{ route('registerations.index') }}">Back to List</a>
    </div>
</body>
</html>