@extends('layouts.app')

@section('content')
<div style="max-width:400px; margin: 3rem auto;">
    <div class="card">
        <h2 style="margin-bottom:1.5rem; text-align:center">Cadastro</h2>

        @if($errors->any())
            <div class="alert-erro">
                @foreach($errors->all() as $erro)
                    <div>{{ $erro }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('cadastro') }}" method="POST">
            @csrf

            <label>Nome</label>
            <input type="text" name="nome" value="{{ old('nome') }}" required>

            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>

            <label>Senha</label>
            <input type="password" name="senha" required>

            <label>Confirmar Senha</label>
            <input type="password" name="senha_confirmation" required>

            <button type="submit" class="btn btn-primary" style="width:100%">Cadastrar</button>
        </form>

        <p style="text-align:center; margin-top:1rem">
            Já tem conta? <a href="{{ route('login') }}">Entrar</a>
        </p>
    </div>
</div>
@endsection