@extends('user.layout')

@section('title', 'Personagens - ' . session('username'))

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">⚔️ Meus Personagens</h1>
    </div>

    <div class="info-grid">
        <div class="info-item">
            <div class="info-label">Máximo de Personagens</div>
            <div class="info-value">{{ $charInfo['char_max_num'] }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Senha de Personagem</div>
            <div class="info-value">{{ $charInfo['charpassword'] ? '✅ Configurada' : '❌ Não configurada' }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Usar Senha de Char</div>
            <div class="info-value">{{ $charInfo['use_charpassword'] ? '✅ Ativado' : '❌ Desativado' }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Status</div>
            <div class="info-value">
                <span style="color: {{ $account->state == 0 ? '#28a745' : '#dc3545' }}">
                    {{ $account->state == 0 ? '✅ Conta Ativa' : '❌ Conta Inativa' }}
                </span>
            </div>
        </div>
    </div>
</div>

@if($characters->count() > 0)
<div class="card">
    <div class="card-header">
        <h2 class="card-title">⚔️ Lista de Personagens ({{ $characters->count() }})</h2>
    </div>

    <div class="characters-table">
        <div class="table-header">
            <div class="col-name">Nome</div>
            <div class="col-level">Nível</div>
            <div class="col-class">Classe</div>
            <div class="col-race">Raça</div>
            <div class="col-gold">Gold</div>
            <div class="col-status">Status</div>
            <div class="col-created">Criado</div>
        </div>

        @foreach($characters as $character)
        <div class="table-row {{ $character->is_online ? 'online' : 'offline' }}">
            <div class="col-name">
                <div class="character-name">{{ $character->given_name }}</div>
                <div class="character-id">ID: {{ $character->id }}</div>
            </div>
            <div class="col-level">
                <span class="level-badge">{{ $character->level }}</span>
            </div>
            <div class="col-class">{{ $character->class_id }}</div>
            <div class="col-race">{{ $character->race_id }}</div>
            <div class="col-gold gold-display">{!! $character->formatted_gold !!}</div>
            <div class="col-status">
                <span class="status-badge {{ $character->is_online ? 'online' : 'offline' }}">
                    {{ $character->status }}
                </span>
            </div>
            <div class="col-created">{{ $character->create_time ? $character->create_time->format('d/m/Y') : '-' }}</div>
        </div>
        @endforeach
    </div>
</div>
@else
<div class="card">
    <div class="card-header">
        <h2 class="card-title">⚔️ Personagens</h2>
    </div>
    <div class="empty-state">
        <div class="empty-icon">🎮</div>
        <div class="empty-message">Você ainda não possui personagens criados.</div>
        <div class="empty-subtitle">Entre no jogo para criar seu primeiro personagem!</div>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header">
        <h2 class="card-title">📋 Informações da Conta</h2>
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
            <div class="info-label">Servidor</div>
            <div class="info-value">{{ $account->worldserver == 0 ? 'Padrão' : 'Servidor ' . $account->worldserver }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">OS Bit</div>
            <div class="info-value">{{ $account->win_os_bit }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">⚙️ Configurações de Personagem</h2>
    </div>

    <div style="background: rgba(255, 193, 7, 0.1); padding: 20px; border-radius: 12px; margin-bottom: 20px;">
        <h4 style="color: #856404; margin-bottom: 10px;">💡 Informações Importantes</h4>
        <p style="color: #856404; margin-bottom: 10px;">
            • <strong>Senha de Personagem:</strong> Protege seus personagens com uma senha adicional
        </p>
        <p style="color: #856404; margin-bottom: 10px;">
            • <strong>Máximo de Personagens:</strong> Limite de personagens que você pode criar
        </p>
        <p style="color: #856404;">
            • <strong>Servidor:</strong> Servidor onde seus personagens estão localizados
        </p>
    </div>

    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
        <a href="{{ route('user.settings') }}" class="btn btn-warning">⚙️ Configurar Personagens</a>
        <a href="{{ route('user.profile') }}" class="btn btn-primary">👤 Editar Perfil</a>
        <a href="{{ route('user.dashboard') }}" class="btn btn-success">🏠 Dashboard</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">🎮 Próximos Passos</h2>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
        <div style="background: rgba(40, 167, 69, 0.1); padding: 20px; border-radius: 12px; border-left: 4px solid #28a745;">
            <h4 style="color: #155724; margin-bottom: 10px;">✅ Conta Configurada</h4>
            <p style="color: #155724; margin-bottom: 15px;">Sua conta está pronta para jogar!</p>
            <a href="{{ route('status') }}" class="btn btn-success btn-sm">📊 Ver Status do Servidor</a>
        </div>

        <div style="background: rgba(102, 126, 234, 0.1); padding: 20px; border-radius: 12px; border-left: 4px solid #667eea;">
            <h4 style="color: #1e3a8a; margin-bottom: 10px;">⚔️ Criar Personagem</h4>
            <p style="color: #1e3a8a; margin-bottom: 15px;">Configure seus personagens no jogo</p>
            <a href="{{ route('user.settings') }}" class="btn btn-primary btn-sm">⚙️ Configurar</a>
        </div>

        <div style="background: rgba(255, 193, 7, 0.1); padding: 20px; border-radius: 12px; border-left: 4px solid #ffc107;">
            <h4 style="color: #856404; margin-bottom: 10px;">🔐 Segurança</h4>
            <p style="color: #856404; margin-bottom: 15px;">Proteja sua conta com senha de personagem</p>
            <a href="{{ route('user.settings') }}" class="btn btn-warning btn-sm">🔒 Configurar</a>
        </div>
    </div>
</div>
@endsection
