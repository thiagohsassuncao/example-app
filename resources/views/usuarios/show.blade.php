@extends('layouts.app')

@section('title', 'Detalhes do Usuário')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>Detalhes do Usuário</h5>
    </div>

    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">Nome</dt>
            <dd class="col-sm-9">{{ $usuario->nome }}</dd>

            <dt class="col-sm-3">E-mail</dt>
            <dd class="col-sm-9">{{ $usuario->email }}</dd>

            <dt class="col-sm-3">Cargo</dt>
            <dd class="col-sm-9">{{ $usuario->cargo }}</dd>

            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9">
                <span class="badge 
                    @if($usuario->status === 'aprovado') bg-success 
                    @elseif($usuario->status === 'reprovado') bg-danger 
                    @else bg-warning text-dark 
                    @endif">
                    {{ ucfirst($usuario->status) }}
                </span>
            </dd>

            @if($usuario->justificativa)
                <dt class="col-sm-3">Justificativa da Reprovação</dt>
                <dd class="col-sm-9">{{ $usuario->justificativa }}</dd>
            @endif

            <dt class="col-sm-3">Criado em</dt>
            <dd class="col-sm-9">{{ $usuario->created_at->format('d/m/Y H:i') }}</dd>

            <dt class="col-sm-3">Atualizado em</dt>
            <dd class="col-sm-9">{{ $usuario->updated_at->format('d/m/Y H:i') }}</dd>
        </dl>

        <div class="mt-3">
            <a href="{{ route('usuarios.edit', $usuario->id) }}" class="btn btn-primary">Editar</a>
            <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Voltar</a>
        </div>
    </div>
</div>
@endsection
