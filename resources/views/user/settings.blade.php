@extends('user.layout')

@section('title', 'Configurações - ' . session('username'))

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">⚙️ Configurações de Personagem</h1>
    </div>

    <form method="POST" action="{{ route('user.settings.update') }}">
        @csrf

        <div class="form-group">
            <label class="form-label" for="charpassword">🔐 Senha de Personagem</label>
            <input type="password"
                   class="form-control"
                   id="charpassword"
                   name="charpassword"
                   placeholder="Digite uma senha para proteger seus personagens"
                   value="{{ old('charpassword', $account->charpassword) }}">
            <small style="color: #666; font-size: 12px; margin-top: 5px; display: block;">
                Esta senha protege seus personagens com uma camada extra de segurança
            </small>
        </div>

        <div class="form-group">
            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                <input type="checkbox"
                       name="use_charpassword"
                       value="1"
                       {{ old('use_charpassword', $account->use_charpassword) ? 'checked' : '' }}
                       style="width: 20px; height: 20px;">
                <span class="form-label" style="margin: 0;">Ativar Senha de Personagem</span>
            </label>
            <small style="color: #666; font-size: 12px; margin-top: 5px; display: block;">
                Quando ativado, será necessário informar a senha de personagem para acessar seus personagens
            </small>
        </div>

        <button type="submit" class="btn btn-primary">
            💾 Salvar Configurações
        </button>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">📊 Informações Atuais</h2>
    </div>

    <div class="info-grid">
        <div class="info-item">
            <div class="info-label">Senha de Personagem</div>
            <div class="info-value">{{ $account->charpassword ? '✅ Configurada' : '❌ Não configurada' }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Usar Senha de Char</div>
            <div class="info-value">{{ $account->use_charpassword ? '✅ Ativado' : '❌ Desativado' }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Máximo de Personagens</div>
            <div class="info-value">{{ $account->char_max_num }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">OS Bit</div>
            <div class="info-value">{{ $account->win_os_bit }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">💡 Dicas de Segurança</h2>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
        <div style="background: rgba(40, 167, 69, 0.1); padding: 20px; border-radius: 12px; border-left: 4px solid #28a745;">
            <h4 style="color: #155724; margin-bottom: 10px;">🔐 Senha de Personagem</h4>
            <p style="color: #155724; margin-bottom: 10px;">
                Use uma senha forte e diferente da senha da sua conta principal.
            </p>
            <p style="color: #155724; font-size: 12px;">
                Recomendamos usar letras, números e símbolos.
            </p>
        </div>

        <div style="background: rgba(255, 193, 7, 0.1); padding: 20px; border-radius: 12px; border-left: 4px solid #ffc107;">
            <h4 style="color: #856404; margin-bottom: 10px;">⚠️ Importante</h4>
            <p style="color: #856404; margin-bottom: 10px;">
                Se você esquecer a senha de personagem, entre em contato com o suporte.
            </p>
            <p style="color: #856404; font-size: 12px;">
                A senha é criptografada e não pode ser recuperada automaticamente.
            </p>
        </div>

        <div style="background: rgba(102, 126, 234, 0.1); padding: 20px; border-radius: 12px; border-left: 4px solid #667eea;">
            <h4 style="color: #1e3a8a; margin-bottom: 10px;">🎮 No Jogo</h4>
            <p style="color: #1e3a8a; margin-bottom: 10px;">
                A senha de personagem será solicitada ao tentar acessar seus personagens.
            </p>
            <p style="color: #1e3a8a; font-size: 12px;">
                Isso protege contra acesso não autorizado aos seus personagens.
            </p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">🚀 Ações Rápidas</h2>
    </div>

    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
        <a href="{{ route('user.characters') }}" class="btn btn-success">⚔️ Ver Personagens</a>
        <a href="{{ route('user.profile') }}" class="btn btn-primary">👤 Editar Perfil</a>
        <a href="{{ route('user.dashboard') }}" class="btn btn-warning">🏠 Dashboard</a>
        <a href="{{ route('user.history') }}" class="btn btn-primary">📊 Histórico</a>
    </div>
</div>
@endsection
