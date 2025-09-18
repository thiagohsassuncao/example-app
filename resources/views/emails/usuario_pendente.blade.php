@component('mail::message')
# Aprovação de Usuário

Um novo cadastro ou alteração foi realizada para o usuário:

**Nome:** {{ $usuario->nome }}  
**Email:** {{ $usuario->email }}  
**Cargo:** {{ $usuario->cargo }}  

@component('mail::button', ['url' => route('usuarios.aprovar', $usuario->id)])
Aprovar
@endcomponent

@component('mail::button', ['url' => route('usuarios.reprovar.form', $usuario->id)])
Reprovar
@endcomponent

@endcomponent
