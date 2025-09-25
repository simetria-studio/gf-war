@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">📊 Dashboard Administrativo</h1>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">{{ $totalAccounts }}</div>
            <div class="stat-label">Total de Contas</div>
        </div>

        <div class="stat-card">
            <div class="stat-number">{{ $totalUsers }}</div>
            <div class="stat-label">Total de Usuários</div>
        </div>

        <div class="stat-card">
            <div class="stat-number">{{ $stats['gf_ls']['accounts'] }}</div>
            <div class="stat-label">Contas (gf_ls)</div>
        </div>

        <div class="stat-card">
            <div class="stat-number">{{ $stats['gf_ms']['users'] }}</div>
            <div class="stat-label">Usuários (gf_ms)</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">👥 Contas Recentes</h2>
    </div>

    @if($recentAccounts->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Nome Real</th>
                    <th>Email</th>
                    <th>Estado</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentAccounts as $account)
                <tr>
                    <td>{{ $account->id }}</td>
                    <td><strong>{{ $account->username }}</strong></td>
                    <td>{{ $account->realname ?: '-' }}</td>
                    <td>{{ $account->email ?: '-' }}</td>
                    <td>
                        @if($account->state == 0)
                            <span style="color: #28a745;">✅ Ativo</span>
                        @else
                            <span style="color: #dc3545;">❌ Inativo</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.user.edit', $account->id) }}" class="btn btn-warning btn-sm">Editar</a>
                        <a href="{{ route('admin.user.delete', $account->id) }}"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Tem certeza que deseja deletar este usuário?')">Deletar</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Nenhuma conta encontrada.</p>
    @endif
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">🔧 Ações Rápidas</h2>
    </div>

    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
        <a href="{{ route('admin.users') }}" class="btn btn-primary">Ver Todos os Usuários</a>
        <a href="{{ route('admin.stats') }}" class="btn btn-success">Ver Estatísticas</a>
        <a href="{{ route('register') }}" class="btn btn-warning">Criar Nova Conta</a>
        <a href="{{ route('status') }}" class="btn btn-primary">Status do Servidor</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">📈 Status das Conexões</h2>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number" style="color: #28a745;">✅</div>
            <div class="stat-label">gf_ls (accounts)</div>
        </div>

        <div class="stat-card">
            <div class="stat-number" style="color: #28a745;">✅</div>
            <div class="stat-label">gf_ms (tb_user)</div>
        </div>

        <div class="stat-card">
            <div class="stat-number" style="color: #28a745;">✅</div>
            <div class="stat-label">gf_gs (padrão)</div>
        </div>

        <div class="stat-card">
            <div class="stat-number" style="color: #28a745;">✅</div>
            <div class="stat-label">PostgreSQL</div>
        </div>
    </div>
</div>
@endsection
