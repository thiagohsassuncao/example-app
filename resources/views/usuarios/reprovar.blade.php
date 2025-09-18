<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reprovar Usuário</title>
</head>
<body>
    <h1>Reprovar Usuário: {{ $usuario->nome }}</h1>

    <form action="{{ route('usuarios.reprovar', $usuario->id) }}" method="POST">
        @csrf
        <label>Justificativa:</label><br>
        <textarea name="justificativa" rows="5" cols="50" required></textarea><br><br>
        <button type="submit">Enviar Justificativa</button>
    </form>
</body>
</html>
