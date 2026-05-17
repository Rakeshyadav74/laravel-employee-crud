<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>employee list</title>
</head>
<body>
    <div class="container">
        <h1>Employee List</h1>
        <a href="{{ route('registerations.create') }}">Add Employee</a>
        <a href="{{ route('registerations.export.excel') }}"class="btn btn-success btn-sm">Export Excel</a>
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Sex</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($registerations as $registeration)
                <tr>
                    <td>{{ $registeration->id }}</td>
                    <td>{{ $registeration->name }}</td>
                    <td>{{ $registeration->email }}</td>
                    <td>{{ $registeration->phone }}</td>
                    <td>{{ $registeration->sex }}</td>
                    <td>{{ $registeration->address }}</td>
                    <td>
                        <a href="{{ route('registerations.show', $registeration->id) }}">View</a>
                        <a href="{{ route('registerations.edit', $registeration->id) }}">Edit</a>
                        <form action="{{ route('registerations.destroy', $registeration->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>