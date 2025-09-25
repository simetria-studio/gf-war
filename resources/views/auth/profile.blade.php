@extends('auth.layout')

@section('title', 'Perfil - GF War')
@section('subtitle', 'Gerencie seu perfil')

@section('content')
<div style="margin-bottom: 30px;">
    <h3 style="color: #333; margin-bottom: 20px;">👤 Informações da Conta</h3>

    <div style="background: rgba(102, 126, 234, 0.1); padding: 20px; border-radius: 12px; margin-bottom: 20px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <div>
                <strong>ID:</strong><br>
                <span style="color: #667eea;">{{ $account->id }}</span>
            </div>
            <div>
                <strong>Username:</strong><br>
                <span style="color: #333;">{{ $account->username }}</span>
            </div>
            <div>
                <strong>Nome Real:</strong><br>
                <span style="color: #333;">{{ $account->realname ?: 'Não informado' }}</span>
            </div>
            <div>
                <strong>Email:</strong><br>
                <span style="color: #333;">{{ $account->email ?: 'Não informado' }}</span>
            </div>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('auth.profile.update') }}">
    @csrf

    <h3 style="color: #333; margin-bottom: 20px;">✏️ Editar Perfil</h3>

    <div class="form-group">
        <label class="form-label" for="realname">👨‍💼 Nome Real</label>
        <input type="text"
               class="form-control"
               id="realname"
               name="realname"
               placeholder="Seu nome completo"
               value="{{ old('realname', $account->realname) }}">
    </div>

    <div class="form-group">
        <label class="form-label" for="email">📧 Email</label>
        <input type="email"
               class="form-control"
               id="email"
               name="email"
               placeholder="seu@email.com"
               value="{{ old('email', $account->email) }}">
    </div>

    <div class="form-group">
        <label class="form-label" for="current_password">🔒 Senha Atual *</label>
        <div class="password-toggle">
            <input type="password"
                   class="form-control"
                   id="current_password"
                   name="current_password"
                   placeholder="Digite sua senha atual"
                   required>
            <button type="button" class="toggle-btn" onclick="togglePassword('current_password')">👁️</button>
        </div>
    </div>

    <div class="form-group">
        <label class="form-label" for="new_password">🔑 Nova Senha</label>
        <div class="password-toggle">
            <input type="password"
                   class="form-control"
                   id="new_password"
                   name="new_password"
                   placeholder="Deixe em branco para manter a senha atual">
            <button type="button" class="toggle-btn" onclick="togglePassword('new_password')">👁️</button>
        </div>
        <small style="color: #666; font-size: 12px;">Deixe em branco se não quiser alterar a senha</small>
    </div>

    <button type="submit" class="btn btn-primary">
        💾 Salvar Alterações
    </button>
</form>

@if($tbUser)
<div style="margin-top: 30px;">
    <h3 style="color: #333; margin-bottom: 20px;">📊 Estatísticas do Jogo</h3>

    <div style="background: rgba(118, 75, 162, 0.1); padding: 20px; border-radius: 12px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <div>
                <strong>Status:</strong><br>
                <span style="color: {{ $tbUser->status == 0 ? '#28a745' : '#dc3545' }}">
                    {{ $tbUser->status == 0 ? '✅ Ativo' : '❌ Inativo' }}
                </span>
            </div>
            <div>
                <strong>Data de Registro:</strong><br>
                <span style="color: #333;">{{ $tbUser->regdate ? $tbUser->regdate->format('d/m/Y H:i') : '-' }}</span>
            </div>
            <div>
                <strong>Último Login:</strong><br>
                <span style="color: #333;">{{ $tbUser->lastlogindate ? $tbUser->lastlogindate->format('d/m/Y H:i') : 'Nunca' }}</span>
            </div>
            <div>
                <strong>IP do Cliente:</strong><br>
                <span style="color: #333;">{{ $tbUser->clientip ?: '-' }}</span>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@section('auth-links')
<p><a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a></p>
<p><a href="{{ route('logout') }}">🚪 Sair</a></p>
@endsection

<script>
function togglePassword(inputId) {
    const passwordInput = document.getElementById(inputId);
    const toggleBtn = passwordInput.nextElementSibling;

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleBtn.textContent = '🙈';
    } else {
        passwordInput.type = 'password';
        toggleBtn.textContent = '👁️';
    }
}
</script>
