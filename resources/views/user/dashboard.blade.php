@extends('user.layout')

@section('title', 'Dashboard - ' . session('username'))

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">👋 Bem-vindo, {{ session('realname') ?: session('username') }}!</h1>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">{{ $stats['account_id'] }}</div>
            <div class="stat-label">ID da Conta</div>
        </div>

        <div class="stat-card">
            <div class="stat-number">{{ $stats['total_characters'] }}</div>
            <div class="stat-label">Total Personagens</div>
        </div>

        <div class="stat-card">
            <div class="stat-number">{{ $stats['online_characters'] }}</div>
            <div class="stat-label">Online</div>
        </div>

        <div class="stat-card">
            <div class="stat-number">{{ $stats['highest_level'] }}</div>
            <div class="stat-label">Nível Máximo</div>
        </div>

        <div class="stat-card">
            <div class="stat-number gold-display">{!! $stats['formatted_total_gold'] !!}</div>
            <div class="stat-label">Gold Total</div>
        </div>

        <div class="stat-card">
            <div class="stat-number">{{ $stats['state'] == 0 ? '✅' : '❌' }}</div>
            <div class="stat-label">Status da Conta</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">📋 Informações da Conta</h2>
    </div>

    <div class="info-grid">
        <div class="info-item">
            <div class="info-label">Username</div>
            <div class="info-value">{{ $stats['username'] }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Nome Real</div>
            <div class="info-value">{{ $stats['realname'] ?: 'Não informado' }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Email</div>
            <div class="info-value">{{ $stats['email'] ?: 'Não informado' }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Senha com Char</div>
            <div class="info-value">{{ $stats['use_charpassword'] ? '✅ Ativada' : '❌ Desativada' }}</div>
        </div>
    </div>
</div>

@if($tbUser)
<div class="card">
    <div class="card-header">
        <h2 class="card-title">📊 Estatísticas do Jogo</h2>
    </div>

    <div class="info-grid">
        <div class="info-item">
            <div class="info-label">Data de Registro</div>
            <div class="info-value">{{ $stats['regdate'] ? $stats['regdate']->format('d/m/Y H:i') : '-' }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Último Login</div>
            <div class="info-value">{{ $stats['lastlogindate'] ? $stats['lastlogindate']->format('d/m/Y H:i') : 'Nunca' }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">IP do Cliente</div>
            <div class="info-value">{{ $stats['clientip'] ?: '-' }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Status no Jogo</div>
            <div class="info-value">
                <span style="color: {{ $stats['status'] == 0 ? '#28a745' : '#dc3545' }}">
                    {{ $stats['status'] == 0 ? '✅ Ativo' : '❌ Inativo' }}
                </span>
            </div>
        </div>
    </div>
</div>
@endif

@if($characters->count() > 0)
<div class="card">
    <div class="card-header">
        <h2 class="card-title">⚔️ Meus Personagens</h2>
    </div>

    <div class="characters-grid">
        @foreach($characters as $character)
        <div class="character-card {{ $character->is_online ? 'online' : 'offline' }}">
            <div class="character-header">
                <div class="character-name">{{ $character->given_name }}</div>
                <div class="character-status">
                    <span class="status-indicator {{ $character->is_online ? 'online' : 'offline' }}"></span>
                    {{ $character->status }}
                </div>
            </div>

            <div class="character-info">
                <div class="info-row">
                    <span class="label">Nível:</span>
                    <span class="value">{{ $character->level }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Classe:</span>
                    <span class="value">{{ $character->class_id }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Raça:</span>
                    <span class="value">{{ $character->race_id }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Gold:</span>
                    <span class="value gold-display">{!! $character->formatted_gold !!}</span>
                </div>
                <div class="info-row">
                    <span class="label">Criado em:</span>
                    <span class="value">{{ $character->create_time ? $character->create_time->format('d/m/Y') : '-' }}</span>
                </div>
            </div>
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
        <h2 class="card-title">🚀 Ações Rápidas</h2>
    </div>

    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
        <a href="{{ route('user.profile') }}" class="btn btn-primary">✏️ Editar Perfil</a>
        <a href="{{ route('user.characters') }}" class="btn btn-success">⚔️ Gerenciar Personagens</a>
        <a href="{{ route('user.settings') }}" class="btn btn-warning">⚙️ Configurações</a>
        <a href="{{ route('user.history') }}" class="btn btn-primary">📊 Ver Histórico</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">🎮 Links Úteis</h2>
    </div>

    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
        <a href="{{ route('register') }}" class="btn btn-success">➕ Criar Nova Conta</a>
        <a href="{{ route('status') }}" class="btn btn-primary">📊 Status do Servidor</a>
        <a href="{{ route('login') }}" class="btn btn-warning">🔐 Trocar Conta</a>
    </div>
</div>
@endsection
