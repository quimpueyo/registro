<!doctype html>
<html>
<head><meta charset="utf-8"><title>Registro</title></head>
<body>
    <h1>Registro</h1>

    @if($errors->any())
        <div style="color:red"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div><label>Usuario</label><input name="username" value="{{ old('username') }}" required></div>
        <div><label>Nombre</label><input name="first_name" value="{{ old('first_name') }}" required></div>
        <div><label>Apellidos</label><input name="last_name" value="{{ old('last_name') }}" required></div>
        <div><label>Email</label><input name="email" type="email" value="{{ old('email') }}" required></div>
        <div><label>Contraseña</label><input name="password" type="password" required></div>
        <div><label>Confirmar contraseña</label><input name="password_confirmation" type="password" required></div>
        <button type="submit">Registrar</button>
    </form>

    <p><a href="{{ route('login') }}">¿Ya tienes cuenta? Inicia sesión</a></p>
</body>
</html>