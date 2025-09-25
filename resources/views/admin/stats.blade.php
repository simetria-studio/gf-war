@extends('admin.layout')

@section('title', 'Estatísticas')

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">📈 Estatísticas Detalhadas</h1>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">{{ $stats['total_accounts'] }}</div>
            <div class="stat-label">Total de Contas</div>
        </div>

        <div class="stat-card">
            <div class="stat-number">{{ $stats['total_users'] }}</div>
            <div class="stat-label">Total de Usuários</div>
        </div>

        <div class="stat-card">
            <div class="stat-number">{{ $stats['accounts_with_email'] }}</div>
            <div class="stat-label">Contas com Email</div>
        </div>

        <div class="stat-card">
            <div class="stat-number">{{ $stats['accounts_today'] }}</div>
            <div class="stat-label">Registros Hoje</div>
        </div>

        <div class="stat-card">
            <div class="stat-number">{{ $stats['accounts_this_week'] }}</div>
            <div class="stat-label">Esta Semana</div>
        </div>

        <div class="stat-card">
            <div class="stat-number">{{ $stats['accounts_this_month'] }}</div>
            <div class="stat-label">Este Mês</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">📊 Registros por Dia (Últimos 30 dias)</h2>
    </div>

    @if($dailyStats->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Registros</th>
                    <th>Barra de Progresso</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $maxCount = $dailyStats->max('count');
                @endphp
                @foreach($dailyStats as $stat)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($stat->date)->format('d/m/Y') }}</td>
                    <td><strong>{{ $stat->count }}</strong></td>
                    <td>
                        <div style="background-color: #e9ecef; border-radius: 10px; height: 20px; width: 200px; position: relative;">
                            <div style="background-color: #667eea; height: 100%; border-radius: 10px; width: {{ $maxCount > 0 ? ($stat->count / $maxCount) * 100 : 0 }}%; transition: width 0.3s;"></div>
                            <span style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 12px; color: #333;">{{ $stat->count }}</span>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-info">
            Nenhum registro encontrado nos últimos 30 dias.
        </div>
    @endif
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">🔍 Análise de Dados</h2>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
        <div>
            <h4>📧 Distribuição de Emails</h4>
            <div style="background-color: #f8f9fa; padding: 15px; border-radius: 5px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span>Com Email:</span>
                    <strong>{{ $stats['accounts_with_email'] }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span>Sem Email:</span>
                    <strong>{{ $stats['total_accounts'] - $stats['accounts_with_email'] }}</strong>
                </div>
                <div style="background-color: #e9ecef; border-radius: 10px; height: 10px; margin-top: 10px;">
                    <div style="background-color: #28a745; height: 100%; border-radius: 10px; width: {{ $stats['total_accounts'] > 0 ? ($stats['accounts_with_email'] / $stats['total_accounts']) * 100 : 0 }}%;"></div>
                </div>
            </div>
        </div>

        <div>
            <h4>📅 Atividade Recente</h4>
            <div style="background-color: #f8f9fa; padding: 15px; border-radius: 5px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span>Hoje:</span>
                    <strong>{{ $stats['accounts_today'] }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span>Esta Semana:</span>
                    <strong>{{ $stats['accounts_this_week'] }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span>Este Mês:</span>
                    <strong>{{ $stats['accounts_this_month'] }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">🎯 Ações Rápidas</h2>
    </div>

    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
        <a href="{{ route('admin.users') }}" class="btn btn-primary">👥 Ver Todos os Usuários</a>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-success">🏠 Dashboard</a>
        <a href="{{ route('register') }}" class="btn btn-warning">➕ Criar Nova Conta</a>
        <a href="{{ route('status') }}" class="btn btn-primary">📊 Status do Servidor</a>
    </div>
</div>
@endsection
