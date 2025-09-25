@extends('user.layout')

@section('title', 'Histórico - ' . session('username'))

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">📊 Histórico da Conta</h1>
    </div>

    <div class="info-grid">
        <div class="info-item">
            <div class="info-label">Data de Registro</div>
            <div class="info-value">{{ $history['regdate'] ? $history['regdate']->format('d/m/Y H:i') : '-' }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Último Login</div>
            <div class="info-value">{{ $history['lastlogindate'] ? $history['lastlogindate']->format('d/m/Y H:i') : 'Nunca' }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">IP do Cliente</div>
            <div class="info-value">{{ $history['clientip'] ?: '-' }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Última Atualização</div>
            <div class="info-value">{{ $history['updatetime'] ? $history['updatetime']->format('d/m/Y H:i') : '-' }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">⏱️ Tempo de Jogo</h2>
    </div>

    <div class="info-grid">
        <div class="info-item">
            <div class="info-label">Tempo Online</div>
            <div class="info-value">{{ $history['health_online_time'] }} minutos</div>
        </div>

        <div class="info-item">
            <div class="info-label">Tempo Offline</div>
            <div class="info-value">{{ $history['health_offline_time'] }} minutos</div>
        </div>

        <div class="info-item">
            <div class="info-label">Último Save de Saúde</div>
            <div class="info-value">{{ $history['last_save_health_time'] ? date('d/m/Y H:i', $history['last_save_health_time']) : '-' }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Total de Tempo</div>
            <div class="info-value">{{ $history['health_online_time'] + $history['health_offline_time'] }} minutos</div>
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
            <div class="info-label">Status no Jogo</div>
            <div class="info-value">
                <span style="color: {{ $tbUser->status == 0 ? '#28a745' : '#dc3545' }}">
                    {{ $tbUser->status == 0 ? '✅ Ativo' : '❌ Inativo' }}
                </span>
            </div>
        </div>

        <div class="info-item">
            <div class="info-label">Autoridade</div>
            <div class="info-value">{{ $tbUser->byauthority }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Valores P</div>
            <div class="info-value">{{ $tbUser->pvalues }}</div>
        </div>

        <div class="info-item">
            <div class="info-label">Bônus</div>
            <div class="info-value">{{ $tbUser->bonus }}</div>
        </div>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header">
        <h2 class="card-title">📈 Resumo da Conta</h2>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
        <div style="background: rgba(40, 167, 69, 0.1); padding: 20px; border-radius: 12px; border-left: 4px solid #28a745;">
            <h4 style="color: #155724; margin-bottom: 10px;">✅ Conta Ativa</h4>
            <p style="color: #155724; margin-bottom: 10px;">
                Sua conta está funcionando normalmente e você pode jogar.
            </p>
            <p style="color: #155724; font-size: 12px;">
                Status: {{ $account->state == 0 ? 'Ativo' : 'Inativo' }}
            </p>
        </div>

        <div style="background: rgba(102, 126, 234, 0.1); padding: 20px; border-radius: 12px; border-left: 4px solid #667eea;">
            <h4 style="color: #1e3a8a; margin-bottom: 10px;">🎮 Tempo de Jogo</h4>
            <p style="color: #1e3a8a; margin-bottom: 10px;">
                Você já jogou {{ $history['health_online_time'] + $history['health_offline_time'] }} minutos.
            </p>
            <p style="color: #1e3a8a; font-size: 12px;">
                Último login: {{ $history['lastlogindate'] ? $history['lastlogindate']->format('d/m/Y') : 'Nunca' }}
            </p>
        </div>

        <div style="background: rgba(255, 193, 7, 0.1); padding: 20px; border-radius: 12px; border-left: 4px solid #ffc107;">
            <h4 style="color: #856404; margin-bottom: 10px;">📅 Membro Desde</h4>
            <p style="color: #856404; margin-bottom: 10px;">
                Você é membro desde {{ $history['regdate'] ? $history['regdate']->format('d/m/Y') : 'Data não disponível' }}.
            </p>
            <p style="color: #856404; font-size: 12px;">
                Conta criada há {{ $history['regdate'] ? $history['regdate']->diffForHumans() : 'tempo desconhecido' }}.
            </p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">🚀 Ações Rápidas</h2>
    </div>

    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
        <a href="{{ route('user.dashboard') }}" class="btn btn-primary">🏠 Dashboard</a>
        <a href="{{ route('user.profile') }}" class="btn btn-success">👤 Editar Perfil</a>
        <a href="{{ route('user.characters') }}" class="btn btn-warning">⚔️ Personagens</a>
        <a href="{{ route('user.settings') }}" class="btn btn-primary">⚙️ Configurações</a>
    </div>
</div>
@endsection
