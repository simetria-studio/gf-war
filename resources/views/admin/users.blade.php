@extends('admin.layout')

@section('title', 'Usuários')

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">👥 Gerenciar Usuários</h1>
    </div>

    <!-- Formulário de busca -->
    <form method="GET" action="{{ route('admin.search') }}" class="search-form">
        <input type="text" name="q" class="form-control" placeholder="Buscar por username, nome real ou email..." value="{{ $query ?? '' }}">
        <button type="submit" class="btn btn-primary">🔍 Buscar</button>
        @if(isset($query))
            <a href="{{ route('admin.users') }}" class="btn btn-warning">Limpar</a>
        @endif
    </form>

    @if(isset($query))
        <div class="alert alert-success">
            Resultados para: <strong>"{{ $query }}"</strong> - {{ $users->total() }} usuário(s) encontrado(s)
        </div>
    @endif

    @if($users->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Nome Real</th>
                    <th>Email</th>
                    <th>Estado</th>
                    <th>Servidor</th>
                    <th>Última Atualização</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td><strong>{{ $user->username }}</strong></td>
                    <td>{{ $user->realname ?: '-' }}</td>
                    <td>{{ $user->email ?: '-' }}</td>
                    <td>
                        @if($user->state == 0)
                            <span style="color: #28a745;">✅ Ativo</span>
                        @else
                            <span style="color: #dc3545;">❌ Inativo</span>
                        @endif
                    </td>
                    <td>
                        @if($user->worldserver == 0)
                            <span style="color: #6c757d;">🌐 Padrão</span>
                        @else
                            <span style="color: #007bff;">🌐 Servidor {{ $user->worldserver }}</span>
                        @endif
                    </td>
                    <td>
                        @if($user->updated_at)
                            {{ $user->updated_at->format('d/m/Y H:i') }}
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.user.edit', $user->id) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
                        <a href="{{ route('admin.user.delete', $user->id) }}"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('⚠️ Tem certeza que deseja deletar o usuário {{ $user->username }}?\n\nEsta ação não pode ser desfeita!')">🗑️ Deletar</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Paginação -->
        <div class="pagination">
            {{ $users->links() }}
        </div>
    @else
        <div class="alert alert-danger">
            @if(isset($query))
                Nenhum usuário encontrado para "{{ $query }}"
            @else
                Nenhum usuário cadastrado ainda.
            @endif
        </div>
    @endif
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">📊 Resumo</h2>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">{{ $users->total() }}</div>
            <div class="stat-label">Total de Usuários</div>
        </div>

        <div class="stat-card">
            <div class="stat-number">{{ $users->where('state', 0)->count() }}</div>
            <div class="stat-label">Usuários Ativos</div>
        </div>

        <div class="stat-card">
            <div class="stat-number">{{ $users->where('email', '!=', '')->whereNotNull('email')->count() }}</div>
            <div class="stat-label">Com Email</div>
        </div>

        <div class="stat-card">
            <div class="stat-number">{{ $users->where('realname', '!=', '')->whereNotNull('realname')->count() }}</div>
            <div class="stat-label">Com Nome Real</div>
        </div>
    </div>
</div>
@endsection
