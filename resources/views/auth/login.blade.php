@extends('auth.layout')

@section('title', 'Login - GF War')
@section('subtitle', 'Faça login em sua conta')

@section('content')
<form method="POST" action="{{ route('login.post') }}">
    @csrf

    <div class="form-group">
        <label class="form-label" for="username">👤 Username</label>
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
        <label class="form-label" for="password">🔒 Senha</label>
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

    <button type="submit" class="btn btn-primary">
        🚀 Entrar
    </button>
</form>
@endsection

@section('auth-links')
<p>Não tem uma conta? <a href="{{ route('register') }}">Criar conta</a></p>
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
