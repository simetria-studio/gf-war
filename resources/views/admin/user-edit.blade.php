@extends('admin.layout')

@section('title', 'Editar Usuário')

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">✏️ Editar Usuário: {{ $user->username }}</h1>
    </div>

    <form method="POST" action="{{ route('admin.user.update', $user->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">ID do Usuário</label>
            <input type="text" class="form-control" value="{{ $user->id }}" readonly>
            <small class="text-muted">ID não pode ser alterado</small>
        </div>

        <div class="form-group">
            <label class="form-label" for="username">Username *</label>
            <input type="text" class="form-control" id="username" name="username" value="{{ old('username', $user->username) }}" required>
            @error('username')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="realname">Nome Real</label>
            <input type="text" class="form-control" id="realname" name="realname" value="{{ old('realname', $user->realname) }}">
            @error('realname')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}">
            @error('email')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="password">Nova Senha</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Deixe em branco para manter a senha atual">
            @error('password')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
            <small class="text-muted">Se preenchido, a senha será alterada em ambos os bancos (accounts e tb_user)</small>
        </div>

        <div class="form-group">
            <label class="form-label">Estado da Conta</label>
            <input type="text" class="form-control" value="{{ $user->state == 0 ? 'Ativo' : 'Inativo' }}" readonly>
            <small class="text-muted">Estado atual: {{ $user->state == 0 ? '✅ Ativo' : '❌ Inativo' }}</small>
        </div>

        <div class="form-group">
            <label class="form-label">Servidor</label>
            <input type="text" class="form-control" value="{{ $user->worldserver == 0 ? 'Padrão' : 'Servidor ' . $user->worldserver }}" readonly>
        </div>

        <div class="form-group">
            <label class="form-label">Informações Adicionais</label>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <div>
                    <strong>Senha com Char:</strong><br>
                    <span style="color: {{ $user->use_charpassword ? '#28a745' : '#dc3545' }}">
                        {{ $user->use_charpassword ? '✅ Sim' : '❌ Não' }}
                    </span>
                </div>
                <div>
                    <strong>Max Personagens:</strong><br>
                    {{ $user->char_max_num }}
                </div>
                <div>
                    <strong>OS Bit:</strong><br>
                    {{ $user->win_os_bit }}
                </div>
            </div>
        </div>

        @if($tbUser)
        <div class="form-group">
            <label class="form-label">Informações do tb_user (gf_ms)</label>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <div>
                    <strong>MID:</strong><br>
                    {{ $tbUser->mid }}
                </div>
                <div>
                    <strong>Status:</strong><br>
                    <span style="color: {{ $tbUser->status == 0 ? '#28a745' : '#dc3545' }}">
                        {{ $tbUser->status == 0 ? '✅ Ativo' : '❌ Inativo' }}
                    </span>
                </div>
                <div>
                    <strong>Data de Registro:</strong><br>
                    {{ $tbUser->regdate ? $tbUser->regdate->format('d/m/Y H:i') : '-' }}
                </div>
                <div>
                    <strong>Último Login:</strong><br>
                    {{ $tbUser->lastlogindate ? $tbUser->lastlogindate->format('d/m/Y H:i') : 'Nunca' }}
                </div>
            </div>
        </div>
        @endif

        <div style="display: flex; gap: 15px; margin-top: 30px;">
            <button type="submit" class="btn btn-success">💾 Salvar Alterações</button>
            <a href="{{ route('admin.users') }}" class="btn btn-warning">↩️ Voltar</a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">🏠 Dashboard</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">⚠️ Ações Perigosas</h2>
    </div>

    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
        <a href="{{ route('admin.user.delete', $user->id) }}"
           class="btn btn-danger"
           onclick="return confirm('⚠️ ATENÇÃO!\n\nVocê está prestes a DELETAR permanentemente o usuário {{ $user->username }}.\n\nEsta ação irá:\n- Remover da tabela accounts (gf_ls)\n- Remover da tabela tb_user (gf_ms)\n- Não pode ser desfeita!\n\nTem certeza?')">🗑️ Deletar Usuário</a>
    </div>
</div>
@endsection
