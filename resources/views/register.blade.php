@extends('auth.layout')

@section('title', 'Registro - GF War')
@section('subtitle', 'Crie sua conta no jogo')

@section('content')
<form method="POST" action="{{ route('register.post') }}">
    @csrf

    <div class="form-group">
        <label class="form-label" for="username">👤 Username *</label>
        <input type="text"
               class="form-control"
               id="username"
               name="username"
               placeholder="Digite seu username"
               value="{{ old('username') }}"
               required
               autofocus>
    </div>

    <div class="form-group">
        <label class="form-label" for="password">🔒 Senha *</label>
        <div class="password-toggle">
            <input type="password"
                   class="form-control"
                   id="password"
                   name="password"
                   placeholder="Digite sua senha"
                   required>
            <button type="button" class="toggle-btn" onclick="togglePassword()">👁️</button>
        </div>
    </div>

    <div class="form-group">
        <label class="form-label" for="realname">👨‍💼 Nome Real</label>
        <input type="text"
               class="form-control"
               id="realname"
               name="realname"
               placeholder="Seu nome completo"
               value="{{ old('realname') }}">
    </div>

    <div class="form-group">
        <label class="form-label" for="email">📧 Email</label>
        <input type="email"
               class="form-control"
               id="email"
               name="email"
               placeholder="seu@email.com"
               value="{{ old('email') }}">
    </div>

    <button type="submit" class="btn btn-primary">
        ✨ Criar Conta
    </button>
</form>

@if(isset($message))
    <div class="alert alert-success" style="margin-top: 20px;">
        {!! $message !!}
    </div>
@endif
@endsection

@section('auth-links')
<p>Já tem uma conta? <a href="{{ route('login') }}">Fazer login</a></p>
<p><a href="{{ route('status') }}">Status do Servidor</a></p>
@endsection

<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleBtn = document.querySelector('.toggle-btn');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleBtn.textContent = '🙈';
    } else {
        passwordInput.type = 'password';
        toggleBtn.textContent = '👁️';
    }
}
</script>
