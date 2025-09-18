<!DOCTYPE html>
<html>
@extends('layouts.app')

@section('title', 'Cadastrar Usuário')
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuário</title>
</head>
<body>
    <h1>Cadastro de Usuário</h1>

    @if (session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul style="color:red;">
            @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('usuarios.store') }}" method="POST">
        @csrf
        <label>Nome:</label><br>
        <input type="text" name="nome" value="{{ old('nome') }}"><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="{{ old('email') }}"><br><br>

        <label>Cargo:</label><br>
        <input type="text" name="cargo" value="{{ old('cargo') }}"><br><br>

        <label>Foto de Perfil:</label><br>
        <input type="file" name="foto"><br><br>

        <button type="submit">Salvar</button>
    </form>
</body>
</html>
