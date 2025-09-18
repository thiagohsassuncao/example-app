<!DOCTYPE html>
<html>
@extends('layouts.app')

@section('title', 'Cadastrar Usuário')

@section('content')
<head>
    <meta charset="UTF-8">
    <title>Editar Usuário</title>
</head>
<body>
    <h1>Editar Usuário</h1>

    @if ($errors->any())
        <ul style="color:red;">
            @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    @endif
    <div class="card-body">
    <form action="{{ route('usuarios.update', $usuario->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nome:</label><br>
        <input type="text" name="nome" value="{{ old('nome', $usuario->nome) }}"><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="{{ old('email', $usuario->email) }}"><br><br>

        <label>Cargo:</label><br>
        <input type="text" name="cargo" value="{{ old('cargo', $usuario->cargo) }}"><br><br>

        <label>Foto de Perfil:</label><br>
        <input type="file" name="foto"><br><br>

        <button type="submit">Atualizar</button>
    </form>
    </div>  
    <form action="{{ route('usuarios.store') }}" method="POST" enctype="multipart/form-data"> 

    <br>
    <a href="{{ route('usuarios.index') }}">Voltar para lista</a>
</body>
@endsection 
</html>
