<!DOCTYPE html>
<html>
@extends('layouts.app')

@section('title', 'Cadastrar Usuário')

@section('content')
<head>
    <meta charset="UTF-8">
    <title>Lista de Usuários</title>
</head>
<body>
    <h1>Usuários</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <button style="background-color: #376D2D; border-radius: 10px; border:2px white; color: white; padding: 1px 2px; margin: 1px 1px; cursor: pointer;">
    <a href="{{ route('usuarios.create') }}" class="nav-link">Cadastrar Novo Usuário</a> 
    </button>

    <button style="background-color: #20E2F0; border-radius: 10px; border:2px white; color: white; padding: 1px 2px; margin: 1px 1px; cursor: pointer;">
    <a href="{{ route('usuarios.relatorio') }}" class="nav-link">Relatório de Usuários</a>
    </button>
    
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Cargo</th>
                <th>Ações</th>
                <th>Foto</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->id }}</td>
                    <td>{{ $usuario->nome }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td>{{ $usuario->cargo }}</td>
                    <td>
                        
                        <button style="background-color: #91D6EF; border-radius: 10px; border:2px white; color: white; padding: 1px 2px; margin: 1px 1px; cursor: pointer;">                           
                        <a href="{{ route('usuarios.edit', $usuario->id) }}" class="nav-link"> Editar</a>
                        </button>
                        
                        <form action="{{ route('usuarios.destroy', $usuario->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <!-- <a type="submit" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a> -->
                            <button style="background-color: #F35481; border-radius: 10px; border:2px white; color: white; padding: 1px 2px; cursor: pointer;" type="submit" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</button>
                        </form>
                        
                    </td>
                    <td>
                        @if ($usuario->foto)
                        <img src="{{ asset('storage/' . $usuario->foto) }}" alt="Foto" width="50">
                        @else
                        -
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Nenhum usuário encontrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
@endsection
</html>