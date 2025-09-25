@extends('user.layout')

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">🧙 Marketplace de Personagens</h1>
    </div>

    <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 30px;">
        <a href="{{ route('user.sell-character') }}" class="btn btn-success">🏷️ Vender Personagem</a>
        <a href="{{ route('user.characters') }}" class="btn btn-primary">⚔️ Meus Personagens</a>
        <a href="{{ route('user.dashboard') }}" class="btn btn-warning">🏠 Dashboard</a>
    </div>

    <div class="alert alert-info">
        <strong>ℹ️ Informação:</strong> Ao comprar um personagem, ele será transferido para sua conta permanentemente.
        Esta ação não pode ser desfeita. O personagem aparecerá na sua lista de personagens após a compra.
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
            <div class="col-gold">Nível/Classe</div>
            <div class="col-price">Preço</div>
            <div class="col-status">Status</div>
            <div class="col-date">Data</div>
            <div class="col-actions">Ações</div>
        </div>

        @foreach($mySales as $sale)
        <div class="table-row">
            <div class="col-character">
                <div class="character-name clickable-character" data-sale-id="{{ $sale->id }}" style="cursor: pointer; color: #667eea; text-decoration: underline;">
                    {{ $sale->character_name }} <span style="font-size: 12px; opacity: 0.7;">👁️</span>
                </div>
                <div class="character-id">ID: {{ $sale->character_id }}</div>
            </div>
            <div class="col-gold">
                <div class="level-badge">{{ $sale->level }}</div>
                <div class="class-name">{{ $sale->class_name }}</div>
            </div>
            <div class="col-price">{{ $sale->formatted_price }}</div>
            <div class="col-status">{!! $sale->status_label !!}</div>
            <div class="col-date">{{ $sale->created_at->format('d/m/Y H:i') }}</div>
            <div class="col-actions">
                @if(in_array($sale->status, ['active','pending']))
                    <form method="POST" action="{{ route('user.character-sales.cancel', $sale->id) }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Cancelar esta venda de personagem?')">
                            ❌ Cancelar
                        </button>
                    </form>
                @else
                    <span class="text-muted">-</span>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

<div class="card">
    <div class="card-header">
        <h2 class="card-title">🛒 Personagens à Venda</h2>
    </div>

    <div class="sales-table">
        <div class="table-header">
            <div class="col-character">Personagem</div>
            <div class="col-gold">Nível/Classe</div>
            <div class="col-price">Preço</div>
            <div class="col-vendor">Vendedor</div>
            <div class="col-status">Status</div>
            <div class="col-date">Data</div>
            <div class="col-actions">Ações</div>
        </div>

        @forelse($allSales as $sale)
        <div class="table-row">
            <div class="col-character">
                <div class="character-name clickable-character" data-sale-id="{{ $sale->id }}" style="cursor: pointer; color: #667eea; text-decoration: underline;">
                    {{ $sale->character_name }} <span style="font-size: 12px; opacity: 0.7;">👁️</span>
                </div>
                <div class="character-id">ID: {{ $sale->character_id }}</div>
            </div>
            <div class="col-gold">
                <div class="level-badge">{{ $sale->level }}</div>
                <div class="class-name">{{ $sale->class_name }}</div>
            </div>
            <div class="col-price">{{ $sale->formatted_price }}</div>
            <div class="col-vendor">
                <div class="account-name">{{ $sale->account_name }}</div>
                <div class="account-id">ID: {{ $sale->account_id }}</div>
            </div>
            <div class="col-status">{!! $sale->status_label !!}</div>
            <div class="col-date">{{ $sale->created_at->format('d/m/Y H:i') }}</div>
            <div class="col-actions">
                @if($sale->account_id != session('user_id'))
                    <form method="POST" action="{{ route('user.character-sales.buy', $sale->id) }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm"
                                onclick="return confirm('Tem certeza que deseja comprar este personagem? Esta ação não pode ser desfeita!')">
                            💰 Comprar
                        </button>
                    </form>
                @else
                    <span class="text-muted">Seu personagem</span>
                @endif
            </div>
        </div>
        @empty
        <div class="empty-state">
            Nenhum personagem à venda no momento.
        </div>
        @endforelse
    </div>

    <div style="padding: 15px;">
        {{ $allSales->links() }}
    </div>
</div>

<!-- Modal de detalhes do personagem -->
<div id="characterModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title">🧙 Detalhes do Personagem</h2>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body" id="characterDetails">
            <!-- Conteúdo será preenchido via JavaScript -->
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('characterModal');
    const closeBtn = document.getElementsByClassName('close')[0];
    const characterDetails = document.getElementById('characterDetails');

    // Dados das vendas injetados pelo servidor
    const salesData = {!! json_encode($allSales->map(function($sale) {
        return [
            'id' => $sale->id,
            'character_id' => $sale->character_id,
            'character_name' => $sale->character_name,
            'level' => $sale->level,
            'class_id' => $sale->class_id,
            'class_name' => $sale->class_name,
            'price' => $sale->formatted_price,
            'status' => $sale->status,
            'description' => $sale->description,
            'account_name' => $sale->account_name,
            'created_at' => $sale->created_at->format('d/m/Y H:i:s')
        ];
    })) !!};

    // Mapeamento de raças
    const RACE_MAP = { 1: 'Humano', 2: 'Kindred', 3: 'Zumi', 4: 'Anuran', 5: 'Ursun' };
    const GENDER_MAP = { 0: 'Masculino', 1: 'Feminino' };

    // Adicionar event listeners para nomes clicáveis
    document.querySelectorAll('.clickable-character').forEach(function(element) {
        element.addEventListener('click', function() {
            const saleId = this.getAttribute('data-sale-id');
            const sale = salesData.find(s => s.id == saleId);

            if (sale) {
                showCharacterDetails(sale);
            }
        });
    });

    function showCharacterDetails(sale) {
        characterDetails.innerHTML = `
            <div class="character-info-grid">
                <div class="info-section">
                    <h3>📋 Informações Básicas</h3>
                    <div class="info-row">
                        <span class="info-label">Nome:</span>
                        <span class="info-value">${sale.character_name}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">ID do Personagem:</span>
                        <span class="info-value">${sale.character_id}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Nível:</span>
                        <span class="info-value">${sale.level}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Classe:</span>
                        <span class="info-value">${sale.class_name}</span>
                    </div>
                </div>

                <div class="info-section">
                    <h3>💰 Informações da Venda</h3>
                    <div class="info-row">
                        <span class="info-label">Preço:</span>
                        <span class="info-value">${sale.price}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Status:</span>
                        <span class="info-value">${sale.status}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Vendedor:</span>
                        <span class="info-value">${sale.account_name}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Data da Venda:</span>
                        <span class="info-value">${sale.created_at}</span>
                    </div>
                </div>

                ${sale.description ? `
                <div class="info-section">
                    <h3>📝 Descrição</h3>
                    <div class="description-text">${sale.description}</div>
                </div>
                ` : ''}

                <div class="info-section">
                    <h3>🎒 Inventário</h3>
                    <div id="inventory-container-${sale.character_id}" class="inventory-container">
                        <div class="loading-inventory">
                            <div class="loading-spinner"></div>
                            Carregando inventário...
                        </div>
                    </div>
                </div>
            </div>
        `;

        modal.style.display = 'block';

        // Carregar inventário do personagem
        loadCharacterInventory(sale.character_id);
    }

    function loadCharacterInventory(characterId) {
        const container = document.getElementById(`inventory-container-${characterId}`);
        if (!container) {
            console.error('Container não encontrado para character ID:', characterId);
            return;
        }
        
        console.log('Carregando inventário para personagem:', characterId);
        
        // Fazer requisição AJAX para carregar inventário
        fetch(`{{ url('/api/character-inventory') }}/${characterId}`)
            .then(response => {
                console.log('Resposta da API:', response);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Dados recebidos:', data);
                if (data.success) {
                    displayInventory(container, data.items, characterId);
                } else {
                    container.innerHTML = '<div class="inventory-error">Erro ao carregar inventário: ' + (data.error || 'Erro desconhecido') + '</div>';
                }
            })
            .catch(error => {
                console.error('Erro ao carregar inventário:', error);
                container.innerHTML = '<div class="inventory-error">Erro ao carregar inventário: ' + error.message + '</div>';
            });
    }

    function displayInventory(container, items, characterId = null) {
        if (!items || items.length === 0) {
            container.innerHTML = '<div class="inventory-empty">Inventário vazio</div>';
            return;
        }
        
        let html = '<div class="inventory-grid">';
        
        items.forEach((item, index) => {
            const itemClass = getItemClassFromType(item.type || item.item_id);
            const iconPath = item.icon_path || '/UI/default.png';
            const itemName = item.name || `Item ${item.item_id}`;
            
            html += `
                <div class="inventory-item ${itemClass}" title="${itemName}">
                    <img src="${iconPath}" alt="${itemName}" class="item-icon" 
                         onerror="this.src='/UI/default.png'">
                    <div class="item-durability">${item.durability}/${item.cur_maxdurability}</div>
                    ${item.bind ? '<div class="item-bound">🔒</div>' : ''}
                    ${item.identify ? '' : '<div class="item-unidentified">?</div>'}
                </div>
            `;
        });
        
        html += '</div>';
        container.innerHTML = html;
    }

    function getItemClassFromType(type) {
        const typeMap = {
            'weapon': 'item-weapon',
            'armor': 'item-armor',
            'accessory': 'item-accessory',
            'consumable': 'item-consumable',
            'material': 'item-material',
            'other': 'item-other'
        };
        return typeMap[type] || 'item-other';
    }

    function getItemClass(itemId) {
        // Mapeamento básico de classes baseado no item_id (fallback)
        if (itemId >= 40000 && itemId < 50000) return 'item-weapon';
        if (itemId >= 30000 && itemId < 40000) return 'item-armor';
        if (itemId >= 20000 && itemId < 30000) return 'item-accessory';
        if (itemId >= 10000 && itemId < 20000) return 'item-consumable';
        return 'item-other';
    }

    function getItemIconPath(itemId) {
        // Buscar no cache de itens ou usar padrão
        const itemInfo = window.itemCache && window.itemCache[itemId];
        if (itemInfo && itemInfo.icon_id) {
            return `/UI/${itemInfo.icon_id}.png`;
        }
        return '/UI/default.png';
    }

    function getItemName(itemId) {
        const itemInfo = window.itemCache && window.itemCache[itemId];
        return itemInfo ? itemInfo.name : `Item ${itemId}`;
    }

    // Fechar modal
    closeBtn.onclick = function() {
        modal.style.display = 'none';
    }

    // Fechar modal clicando fora dele
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }
});
</script>

<style>
/* Estilos para o modal */
.modal {
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
    backdrop-filter: blur(5px);
}

.modal-content {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    margin: 2% auto;
    padding: 0;
    border-radius: 20px;
    width: 90%;
    max-width: 800px;
    max-height: 90vh;
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    border: 1px solid rgba(255, 255, 255, 0.2);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.modal-header {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 20px 30px;
    border-radius: 20px 20px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-title {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 600;
}

.close {
    color: white;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    transition: opacity 0.3s;
}

.close:hover {
    opacity: 0.7;
}

.modal-body {
    padding: 30px;
    overflow-y: auto;
    flex: 1;
    max-height: calc(90vh - 120px); /* Altura total menos header */
    scrollbar-width: thin;
    scrollbar-color: #667eea #f1f1f1;
}

.modal-body::-webkit-scrollbar {
    width: 10px;
}

.modal-body::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 5px;
}

.modal-body::-webkit-scrollbar-thumb {
    background: #667eea;
    border-radius: 5px;
}

.modal-body::-webkit-scrollbar-thumb:hover {
    background: #5a6fd8;
}

.character-info-grid {
    display: grid;
    gap: 25px;
}

.info-section {
    background: rgba(102, 126, 234, 0.05);
    padding: 20px;
    border-radius: 15px;
    border-left: 4px solid #667eea;
}

.info-section h3 {
    margin: 0 0 15px 0;
    color: #333;
    font-size: 1.1rem;
    font-weight: 600;
}

.info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    padding: 8px 0;
    border-bottom: 1px solid rgba(0,0,0,0.05);
}

.info-row:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.info-label {
    font-weight: 600;
    color: #666;
    font-size: 14px;
}

.info-value {
    font-weight: 500;
    color: #333;
    font-size: 14px;
}

.description-text {
    background: rgba(255, 255, 255, 0.8);
    padding: 15px;
    border-radius: 10px;
    border: 1px solid rgba(0,0,0,0.1);
    font-style: italic;
    color: #555;
    line-height: 1.5;
}

.clickable-character:hover {
    color: #764ba2 !important;
    text-decoration: underline !important;
}

/* Estilos para o inventário */
.inventory-container {
    margin-top: 15px;
}

.inventory-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(60px, 1fr));
    gap: 8px;
    max-height: 400px;
    overflow-y: auto;
    padding: 10px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 10px;
    border: 1px solid rgba(0, 0, 0, 0.1);
    scrollbar-width: thin;
    scrollbar-color: #667eea #f1f1f1;
    min-height: 100px; /* Garantir altura mínima */
}

.inventory-grid::-webkit-scrollbar {
    width: 8px;
}

.inventory-grid::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.inventory-grid::-webkit-scrollbar-thumb {
    background: #667eea;
    border-radius: 4px;
}

.inventory-grid::-webkit-scrollbar-thumb:hover {
    background: #5a6fd8;
}

.inventory-item {
    position: relative;
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.9);
    border: 2px solid #ddd;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    overflow: hidden;
}

.inventory-item:hover {
    transform: scale(1.1);
    border-color: #667eea;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.item-icon {
    width: 48px;
    height: 48px;
    object-fit: contain;
    image-rendering: pixelated;
}

.item-durability {
    position: absolute;
    bottom: 2px;
    right: 2px;
    background: rgba(0, 0, 0, 0.7);
    color: white;
    font-size: 10px;
    padding: 1px 3px;
    border-radius: 3px;
    font-weight: bold;
}

.item-bound {
    position: absolute;
    top: 2px;
    right: 2px;
    font-size: 12px;
    color: #ff6b6b;
}

.item-unidentified {
    position: absolute;
    top: 2px;
    left: 2px;
    background: rgba(255, 0, 0, 0.8);
    color: white;
    font-size: 10px;
    padding: 1px 3px;
    border-radius: 3px;
    font-weight: bold;
}

/* Classes de tipo de item */
.item-weapon {
    border-color: #ff6b6b;
    background: linear-gradient(135deg, rgba(255, 107, 107, 0.1), rgba(255, 255, 255, 0.9));
}

.item-armor {
    border-color: #4ecdc4;
    background: linear-gradient(135deg, rgba(78, 205, 196, 0.1), rgba(255, 255, 255, 0.9));
}

.item-accessory {
    border-color: #45b7d1;
    background: linear-gradient(135deg, rgba(69, 183, 209, 0.1), rgba(255, 255, 255, 0.9));
}

.item-consumable {
    border-color: #96ceb4;
    background: linear-gradient(135deg, rgba(150, 206, 180, 0.1), rgba(255, 255, 255, 0.9));
}

.item-material {
    border-color: #a55eea;
    background: linear-gradient(135deg, rgba(165, 94, 234, 0.1), rgba(255, 255, 255, 0.9));
}

.item-other {
    border-color: #feca57;
    background: linear-gradient(135deg, rgba(254, 202, 87, 0.1), rgba(255, 255, 255, 0.9));
}

.loading-inventory {
    text-align: center;
    color: #666;
    font-style: italic;
    padding: 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
}

.loading-spinner {
    width: 30px;
    height: 30px;
    border: 3px solid #f3f3f3;
    border-top: 3px solid #667eea;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.inventory-error {
    text-align: center;
    color: #ff6b6b;
    padding: 20px;
}

.inventory-empty {
    text-align: center;
    color: #999;
    font-style: italic;
    padding: 20px;
}

@media (max-width: 768px) {
    .modal-content {
        width: 95%;
        margin: 5% auto;
        max-height: 95vh;
    }
    
    .modal-header {
        padding: 15px 20px;
    }
    
    .modal-body {
        padding: 20px;
        max-height: calc(95vh - 100px);
    }
    
    .info-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
    
    .inventory-grid {
        max-height: 300px;
        grid-template-columns: repeat(auto-fill, minmax(50px, 1fr));
    }
    
    .inventory-item {
        width: 50px;
        height: 50px;
    }
    
    .item-icon {
        width: 40px;
        height: 40px;
    }
}
</style>

@endsection


