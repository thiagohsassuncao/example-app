<h1>Usuário pendente de aprovação</h1>
<p>Nome: {{ $usuario->nome }}</p>
<p>Email: {{ $usuario->email }}</p>

<p><a href="{{ route('usuarios.aprovar', $usuario->id) }}">Aprovar</a></p>
<p><a href="{{ route('usuarios.reprovar.form', $usuario->id) }}">Reprovar</a></p>
