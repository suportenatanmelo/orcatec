@extends('layout')
@section('content')
<h1>PhoneTech Pro</h1>
<form method="post">@csrf
<label>E-mail<input type="email" name="email" value="{{ old('email') }}" required></label>
<label>Senha<input type="password" name="password" required></label>
<button>Entrar</button>
</form>
@endsection
