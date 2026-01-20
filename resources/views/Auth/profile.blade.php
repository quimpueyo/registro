<!doctype html>
<html>
<head><meta charset="utf-8"><title>Mi perfil</title></head>
<body>
    <h1>Mi perfil</h1>

    @if(session('success'))<div style="color:green">{{ session('success') }}</div>@endif
    @if(session('error'))<div style="color:red">{{ session('error') }}</div>@endif

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        <div><label>Usuario (no editable)</label><input disabled value="{{ $user->username }}"></div>
        <div><label>Nombre</label><input name="first_name" value="{{ old('first_name', $user->first_name) }}" required></div>
        <div><label>Apellidos</label><input name="last_name" value="{{ old('last_name', $user->last_name) }}" required></div>
        <div><label>Email</label><input name="email" type="email" value="{{ old('email', $user->email) }}" required></div>
        <div><label>Nueva contraseña (opcional)</label><input name="password" type="password" placeholder="Dejar vacío para no cambiar"></div>
        <div><label>Confirmar nueva contraseña</label><input name="password_confirmation" type="password"></div>
        <button type="submit">Guardar</button>
    </form>

    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Cerrar sesión</button></form>
</body>
</html>