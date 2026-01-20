<!doctype html>
<html>
<head><meta charset="utf-8"><title>Listado de usuarios</title></head>
<body>
    <h1>Listado de usuarios (Admin)</h1>

    <p><a href="{{ route('profile') }}">Mi perfil</a></p>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead><tr><th>Usuario</th><th>Nombre</th><th>Apellidos</th><th>Email</th><th>Rol</th></tr></thead>
        <tbody>
            @foreach($users as $u)
                <tr>
                    <td>{{ $u->username }}</td>
                    <td>{{ $u->first_name }}</td>
                    <td>{{ $u->last_name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->role }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Cerrar sesión</button></form>
</body>
</html>