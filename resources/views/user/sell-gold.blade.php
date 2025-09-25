@extends('user.layout')

@section('title', 'Vender Gold - ' . session('username'))

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">💰 Vender Gold</h1>
    </div>

    <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 30px;">
        <a href="{{ route('user.gold-sales') }}" class="btn btn-primary">🪙 Marketplace</a>
        <a href="{{ route('user.characters') }}" class="btn btn-warning">⚔️ Meus Personagens</a>
        <a href="{{ route('user.dashboard') }}" class="btn btn-success">🏠 Dashboard</a>
    </div>
</div>

@if($characters->count() > 0)
<div class="card">
    <div class="card-header">
        <h2 class="card-title">⚔️ Escolha o Personagem</h2>
    </div>

    <div class="characters-grid">
        @foreach($characters as $character)
        <div class="character-card {{ $character->is_online ? 'online' : 'offline' }}"
             onclick="selectCharacter({{ $character->id }}, '{{ $character->given_name }}', {{ $character->gold }})">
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
                    <span class="label">Gold Disponível:</span>
                    <span class="value gold-display">{!! $character->formatted_gold !!}</span>
                </div>
                <div class="info-row">
                    <span class="label">Gold em Ouro:</span>
                    <span class="value">{{ floor($character->gold / 10000) }} ouro</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="card" id="sell-form" style="display: none;">
    <div class="card-header">
        <h2 class="card-title">💰 Configurar Venda</h2>
    </div>

    <form method="POST" action="{{ route('user.sell-gold.post') }}">
        @csrf

        <input type="hidden" id="character_id" name="character_id" value="">

        <div class="form-group">
            <label class="form-label" for="character_name">👤 Personagem Selecionado</label>
            <input type="text" class="form-control" id="character_name" readonly>
        </div>

        <div class="form-group">
            <label class="form-label" for="gold_amount">🪙 Quantidade de Ouro</label>
            <input type="number"
                   class="form-control"
                   id="gold_amount"
                   name="gold_amount"
                   min="1"
                   max="0"
                   placeholder="Digite a quantidade de ouro"
                   required>
            <small class="form-text text-muted">Máximo: <span id="max_gold">0</span> ouro</small>
        </div>

        <div class="form-group">
            <label class="form-label" for="price_per_gold">💵 Preço por Ouro (R$)</label>
            <input type="number"
                   class="form-control"
                   id="price_per_gold"
                   name="price_per_gold"
                   step="0.01"
                   min="0.01"
                   placeholder="Ex: 0.50"
                   required>
            <small class="form-text text-muted">Exemplo: R$ 0,50 por ouro</small>
        </div>

        <div class="form-group">
            <label class="form-label" for="description">📝 Descrição (Opcional)</label>
            <textarea class="form-control"
                      id="description"
                      name="description"
                      rows="3"
                      placeholder="Adicione uma descrição para sua venda..."
                      maxlength="500"></textarea>
            <small class="form-text text-muted">Máximo 500 caracteres</small>
        </div>

        <div class="form-group">
            <label class="form-label">💰 Resumo da Venda</label>
            <div style="background: rgba(102, 126, 234, 0.1); padding: 20px; border-radius: 12px; border-left: 4px solid #667eea;">
                <div class="info-row">
                    <span class="label">Quantidade:</span>
                    <span class="value" id="summary_amount">0 ouro</span>
                </div>
                <div class="info-row">
                    <span class="label">Preço por Ouro:</span>
                    <span class="value" id="summary_price">R$ 0,00</span>
                </div>
                <div class="info-row">
                    <span class="label">Total:</span>
                    <span class="value" id="summary_total" style="font-weight: bold; color: #28a745;">R$ 0,00</span>
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 15px; flex-wrap: wrap;">
            <button type="submit" class="btn btn-success">
                💰 Colocar à Venda
            </button>
            <button type="button" class="btn btn-secondary" onclick="resetForm()">
                🔄 Limpar
            </button>
        </div>
    </form>
</div>

@else
<div class="card">
    <div class="card-header">
        <h2 class="card-title">⚔️ Personagens</h2>
    </div>
    <div class="empty-state">
        <div class="empty-icon">⚔️</div>
        <div class="empty-message">Nenhum personagem com gold disponível encontrado.</div>
        <div class="empty-subtitle">Seus personagens precisam ter gold para poder vendê-lo.</div>
        <a href="{{ route('user.characters') }}" class="btn btn-primary" style="margin-top: 15px;">⚔️ Ver Personagens</a>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header">
        <h2 class="card-title">⚠️ Informações Importantes</h2>
    </div>

    <div style="background: rgba(255, 193, 7, 0.1); padding: 20px; border-radius: 12px; margin-bottom: 20px;">
        <h4 style="color: #856404; margin-bottom: 10px;">💡 Como Funciona</h4>
        <ul style="color: #856404; margin-bottom: 10px;">
            <li><strong>Gold é removido imediatamente</strong> do personagem quando você coloca à venda</li>
            <li><strong>Você pode cancelar</strong> a venda a qualquer momento e o gold será devolvido</li>
            <li><strong>Preço é por ouro</strong>, não por copper (1 ouro = 10.000 copper)</li>
            <li><strong>Transações são seguras</strong> e protegidas pelo sistema</li>
        </ul>
    </div>

    <div style="background: rgba(220, 53, 69, 0.1); padding: 20px; border-radius: 12px;">
        <h4 style="color: #721c24; margin-bottom: 10px;">🚨 Atenção</h4>
        <ul style="color: #721c24;">
            <li>Verifique se o preço está correto antes de confirmar</li>
            <li>O gold será removido do personagem imediatamente</li>
            <li>Certifique-se de que o personagem não está online no jogo</li>
        </ul>
    </div>
</div>
@endsection

<script>
let selectedCharacter = null;

function selectCharacter(characterId, characterName, goldAmount) {
    selectedCharacter = {
        id: characterId,
        name: characterName,
        gold: goldAmount
    };

    // Preencher formulário
    document.getElementById('character_id').value = characterId;
    document.getElementById('character_name').value = characterName;
    document.getElementById('max_gold').textContent = Math.floor(goldAmount / 10000);
    document.getElementById('gold_amount').max = Math.floor(goldAmount / 10000);

    // Mostrar formulário
    document.getElementById('sell-form').style.display = 'block';

    // Scroll para o formulário
    document.getElementById('sell-form').scrollIntoView({ behavior: 'smooth' });

    // Destacar personagem selecionado
    document.querySelectorAll('.character-card').forEach(card => {
        card.style.border = '2px solid transparent';
    });
    event.currentTarget.style.border = '2px solid #28a745';
}

function resetForm() {
    document.getElementById('sell-form').style.display = 'none';
    document.getElementById('character_id').value = '';
    document.getElementById('character_name').value = '';
    document.getElementById('gold_amount').value = '';
    document.getElementById('price_per_gold').value = '';
    document.getElementById('description').value = '';
    updateSummary();

    // Remover destaque dos personagens
    document.querySelectorAll('.character-card').forEach(card => {
        card.style.border = '2px solid transparent';
    });
}

function updateSummary() {
    const amount = parseInt(document.getElementById('gold_amount').value) || 0;
    const price = parseFloat(document.getElementById('price_per_gold').value) || 0;
    const total = amount * price;

    document.getElementById('summary_amount').textContent = amount + ' ouro';
    document.getElementById('summary_price').textContent = 'R$ ' + price.toFixed(2).replace('.', ',');
    document.getElementById('summary_total').textContent = 'R$ ' + total.toFixed(2).replace('.', ',');
}

// Event listeners
document.getElementById('gold_amount').addEventListener('input', updateSummary);
document.getElementById('price_per_gold').addEventListener('input', updateSummary);
</script>
