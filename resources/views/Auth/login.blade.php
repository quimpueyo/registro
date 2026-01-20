<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title></head>
<body>
    <h1>Login</h1>

    @if($errors->any())
        <div style="color:red"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div><label>Usuario</label><input name="username" value="{{ old('username') }}" required></div>
        <div><label>Contraseña</label><input name="password" type="password" required></div>
        <div><label><input type="checkbox" name="remember"> Recordarme</label></div>
        <button type="submit">Entrar</button>
    </form>

    <p><a href="{{ route('register') }}">Crear cuenta</a></p>
</body>
</html>