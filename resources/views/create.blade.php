<!DOCTYPE html>
<html>
@extends('layouts.app')

@section('title', 'Cadastrar Usuário')

@section('content')
<head>
    <meta charset="UTF-8">
    <title>Novo Usuário</title>
</head>
<body>
    <div class="card-header">
    <h1>Novo Usuário</h1>
    </div>
    @if ($errors->any())
        <ul style="color:red;">
            @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    @endif
    <div class="card-body">
    <form action="{{ route('usuarios.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
        <label>Nome:</label><br>
        <input type="text" name="nome" value="{{ old('nome') }}"><br><br>
        </div>
        <div class="mb-3">
        <label>Email:</label><br>
        <input type="email" name="email" value="{{ old('email') }}"><br><br>
        </div>
        <div class="mb-3">
        <label>Cargo:</label><br>
        <input type="text" name="cargo" value="{{ old('cargo') }}"><br><br>  
        </div>
        <div class="mb-3">
        <label>Foto de Perfil:</label><br>
        <input type="file" name="foto"><br><br>
        </div>
        <button type="submit">Salvar</button>

    </form> 
    </div>     
         
    <br>
    <a href="{{ route('usuarios.index') }}">Voltar para lista</a>
</body>
@endsection 
</html>
