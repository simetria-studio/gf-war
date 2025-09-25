@extends('user.layout')

@section('title', 'Vendas de Gold - ' . session('username'))

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">🪙 Marketplace de Gold</h1>
    </div>

    <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 30px;">
        <a href="{{ route('user.sell-gold') }}" class="btn btn-success">💰 Vender Gold</a>
        <a href="{{ route('user.characters') }}" class="btn btn-primary">⚔️ Meus Personagens</a>
        <a href="{{ route('user.dashboard') }}" class="btn btn-warning">🏠 Dashboard</a>
        <form method="POST" action="{{ route('user.gold-sales.sync') }}" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-info">🔄 Sincronizar</button>
        </form>
        <a href="{{ route('user.gold-sales.debug') }}" class="btn btn-info" target="_blank">🔍 Debug</a>
    </div>
</div>

@if($mySales->count() > 0)
<div class="card">
    <div class="card-header">
        <h2 class="card-title">📋 Minhas Vendas ({{ $mySales->count() }})</h2>
    </div>

    <div class="sales-table">
        <div class="table-header">
            <div class="col-character">Personagem</div>
            <div class="col-gold">Gold</div>
            <div class="col-price">Preço</div>
            <div class="col-status">Status</div>
            <div class="col-date">Data</div>
            <div class="col-actions">Ações</div>
        </div>

        @foreach($mySales as $sale)
        <div class="table-row">
            <div class="col-character">
                <div class="character-name">{{ $sale->character_name }}</div>
                <div class="character-id">ID: {{ $sale->character_id }}</div>
            </div>
            <div class="col-gold gold-display">{!! $sale->formatted_gold !!}</div>
            <div class="col-price">{{ $sale->formatted_price }}</div>
            <div class="col-status">{!! $sale->status_label !!}</div>
            <div class="col-date">{{ $sale->created_at->format('d/m/Y H:i') }}</div>
            <div class="col-actions">
                @if($sale->status === 'active')
                    <form method="POST" action="{{ route('user.gold-sales.cancel', $sale->id) }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Tem certeza que deseja cancelar esta venda? O gold será devolvido ao personagem.')">
                            ❌ Cancelar
                        </button>
                    </form>
                @elseif($sale->status === 'pending')
                    <span class="text-warning">⏳ Aguardando</span>
                @else
                    <span class="text-muted">-</span>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    @if($mySales->where('status', 'pending')->count() > 0)
    <div class="alert alert-warning mt-3">
        <strong>⚠️ Atenção:</strong> Você tem {{ $mySales->where('status', 'pending')->count() }} venda(s) pendente(s).
        Faça logout/login no jogo para sincronizar o gold, ou clique em "🔄 Sincronizar" para tentar novamente.
    </div>
    @endif
</div>
@else
<div class="card">
    <div class="card-header">
        <h2 class="card-title">📋 Minhas Vendas</h2>
    </div>
    <div class="empty-state">
        <div class="empty-icon">💰</div>
        <div class="empty-message">Você ainda não possui vendas de gold.</div>
        <div class="empty-subtitle">Comece vendendo gold dos seus personagens!</div>
        <a href="{{ route('user.sell-gold') }}" class="btn btn-success" style="margin-top: 15px;">💰 Vender Gold</a>
    </div>
</div>
@endif

@if($allSales->count() > 0)
<div class="card">
    <div class="card-header">
        <h2 class="card-title">🏪 Gold Disponível para Compra ({{ $allSales->total() }})</h2>
    </div>

    <div class="sales-table">
        <div class="table-header">
            <div class="col-character">Vendedor</div>
            <div class="col-character-name">Personagem</div>
            <div class="col-gold">Gold</div>
            <div class="col-price">Preço</div>
            <div class="col-date">Data</div>
            <div class="col-actions">Ações</div>
        </div>

        @foreach($allSales as $sale)
        <div class="table-row">
            <div class="col-character">
                <div class="account-name">{{ $sale->account_name }}</div>
                <div class="account-id">ID: {{ $sale->account_id }}</div>
            </div>
            <div class="col-character-name">{{ $sale->character_name }}</div>
            <div class="col-gold gold-display">{!! $sale->formatted_gold !!}</div>
            <div class="col-price">{{ $sale->formatted_price }}</div>
            <div class="col-date">{{ $sale->created_at->format('d/m/Y H:i') }}</div>
            <div class="col-actions">
                <button class="btn btn-primary btn-sm" onclick="alert('Funcionalidade de compra será implementada em breve!')">
                    💳 Comprar
                </button>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Paginação -->
    <div style="margin-top: 20px; text-align: center;">
        {{ $allSales->links() }}
    </div>
</div>
@else
<div class="card">
    <div class="card-header">
        <h2 class="card-title">🏪 Gold Disponível</h2>
    </div>
    <div class="empty-state">
        <div class="empty-icon">🏪</div>
        <div class="empty-message">Não há gold disponível para compra no momento.</div>
        <div class="empty-subtitle">Seja o primeiro a vender gold!</div>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header">
        <h2 class="card-title">ℹ️ Como Funciona</h2>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
        <div style="background: rgba(40, 167, 69, 0.1); padding: 20px; border-radius: 12px; border-left: 4px solid #28a745;">
            <h4 style="color: #155724; margin-bottom: 10px;">💰 Vender Gold</h4>
            <p style="color: #155724; margin-bottom: 15px;">Escolha um personagem e defina a quantidade e preço do gold que deseja vender.</p>
            <ul style="color: #155724; font-size: 14px;">
                <li>O gold é removido imediatamente do personagem</li>
                <li>Você pode cancelar a venda a qualquer momento</li>
                <li>O gold será devolvido ao cancelar</li>
            </ul>
        </div>

        <div style="background: rgba(102, 126, 234, 0.1); padding: 20px; border-radius: 12px; border-left: 4px solid #667eea;">
            <h4 style="color: #1e3a8a; margin-bottom: 10px;">💳 Comprar Gold</h4>
            <p style="color: #1e3a8a; margin-bottom: 15px;">Funcionalidade de compra será implementada em breve.</p>
            <ul style="color: #1e3a8a; font-size: 14px;">
                <li>Escolha entre as ofertas disponíveis</li>
                <li>Pagamento seguro via PIX</li>
                <li>Gold entregue instantaneamente</li>
            </ul>
        </div>

        <div style="background: rgba(255, 193, 7, 0.1); padding: 20px; border-radius: 12px; border-left: 4px solid #ffc107;">
            <h4 style="color: #856404; margin-bottom: 10px;">🔒 Segurança</h4>
            <p style="color: #856404; margin-bottom: 15px;">Sistema seguro com transações protegidas.</p>
            <ul style="color: #856404; font-size: 14px;">
                <li>Transações em tempo real</li>
                <li>Histórico completo de vendas</li>
                <li>Suporte 24/7</li>
            </ul>
        </div>
    </div>
</div>
@endsection
