<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h1>Gestió d’usuaris</h1>

<table class="table table-bordered mt-4">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Acció</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->role }}</td>
            <td>
                <form method="POST" action="/admin/users/{{ $user->id }}/role">
                    @csrf
                    @method('PUT')
                    <button class="btn btn-sm btn-warning"> Canviar rol </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
