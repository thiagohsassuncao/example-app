@extends('layouts.app')

@section('title', 'Relatório de Usuários')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Relatório de Usuários</h5>
    </div>

    <br>
    <div class="col-auto">
    <button style="background-color: #91D6EF; border-radius: 10px ; color: black; padding: 1px 2px; margin: 1px 1px; cursor: pointer;">
    <a href="{{ route('usuarios.index') }}" class="nav-link">Voltar para lista</a>
    </button>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('usuarios.relatorio') }}" class="row g-3 mb-4">
            <div class="col-auto">
                <select name="status" class="form-select">
                    <option value="">-- Todos --</option>
                    <option value="aprovado" {{ $status === 'aprovado' ? 'selected' : '' }}>Aprovado</option>
                    <option value="reprovado" {{ $status === 'reprovado' ? 'selected' : '' }}>Reprovado</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Filtrar</button>
            </div>
        </form>

        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Cargo</th>
                    <th>Status</th>
                    <th>Data de Cadastro</th>
                    <th>Justificativa</th>
                </tr>
            </thead>
            <tbody>
                @forelse($usuarios as $usuario)
                    <tr>
                        <td>{{ $usuario->nome }}</td>
                        <td>{{ $usuario->email }}</td>
                        <td>{{ $usuario->cargo }}</td>
                        <td>
                            <span class="badge 
                                @if($usuario->status === 'aprovado') bg-success 
                                @elseif($usuario->status === 'reprovado') bg-danger 
                                @else bg-warning text-dark 
                                @endif">
                                {{ ucfirst($usuario->status) }}
                            </span>
                        </td>
                        <td>{{ $usuario->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $usuario->justificativa ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Nenhum usuário encontrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
