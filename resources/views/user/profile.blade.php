@extends('user.layout')

@section('title', 'Perfil - ' . session('username'))

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">👤 Meu Perfil</h1>
    </div>

    <form method="POST" action="{{ route('user.profile.update') }}">
        @csrf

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
            <input type="password"
                   class="form-control"
                   id="current_password"
                   name="current_password"
                   placeholder="Digite sua senha atual"
                   required>
        </div>

        <div class="form-group">
            <label class="form-label" for="new_password">🔑 Nova Senha</label>
            <input type="password"
                   class="form-control"
                   id="new_password"
                   name="new_password"
                   placeholder="Deixe em branco para manter a senha atual">
            <small style="color: #666; font-size: 12px; margin-top: 5px; display: block;">
                Deixe em branco se não quiser alterar a senha
            </small>
        </div>

        <button type="submit" class="btn btn-primary">
            💾 Salvar Alterações
        </button>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">📊 Informações da Conta</h2>
    </div>

    <div class="info-grid">
        <div class="info-item">
            <div class="info-label">ID da Conta</div>
            <div class="info-value">{{ $account->id }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Username</div>
            <div class="info-value">{{ $account->username }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Estado da Conta</div>
            <div class="info-value">
                <span style="color: {{ $account->state == 0 ? '#28a745' : '#dc3545' }}">
                    {{ $account->state == 0 ? '✅ Ativo' : '❌ Inativo' }}
                </span>
            </div>
        </div>

        <div class="info-item">
            <div class="info-label">Servidor</div>
            <div class="info-value">{{ $account->worldserver == 0 ? 'Padrão' : 'Servidor ' . $account->worldserver }}</div>
        </div>
    </div>
</div>

@if($tbUser)
<div class="card">
    <div class="card-header">
        <h2 class="card-title">🎮 Estatísticas do Jogo</h2>
    </div>

    <div class="info-grid">
        <div class="info-item">
            <div class="info-label">Data de Registro</div>
            <div class="info-value">{{ $tbUser->regdate ? $tbUser->regdate->format('d/m/Y H:i') : '-' }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Último Login</div>
            <div class="info-value">{{ $tbUser->lastlogindate ? $tbUser->lastlogindate->format('d/m/Y H:i') : 'Nunca' }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">IP do Cliente</div>
            <div class="info-value">{{ $tbUser->clientip ?: '-' }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Status no Jogo</div>
            <div class="info-value">
                <span style="color: {{ $tbUser->status == 0 ? '#28a745' : '#dc3545' }}">
                    {{ $tbUser->status == 0 ? '✅ Ativo' : '❌ Inativo' }}
                </span>
            </div>
        </div>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header">
        <h2 class="card-title">⚙️ Configurações de Personagem</h2>
    </div>

    <div class="info-grid">
        <div class="info-item">
            <div class="info-label">Senha de Personagem</div>
            <div class="info-value">{{ $account->charpassword ? '✅ Configurada' : '❌ Não configurada' }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Usar Senha de Char</div>
            <div class="info-value">{{ $account->use_charpassword ? '✅ Sim' : '❌ Não' }}</div>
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

    <div style="margin-top: 20px;">
        <a href="{{ route('user.settings') }}" class="btn btn-warning">⚙️ Configurar Personagens</a>
    </div>
</div>
@endsection
