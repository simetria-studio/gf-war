@extends('user.layout')

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">🏷️ Vender Personagem</h1>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('user.sell-character.post') }}">
            @csrf
            <div class="form-group">
                <label for="character_id">Personagem</label>
                <select id="character_id" name="character_id" class="form-control" required>
                    <option value="">Selecione um personagem</option>
                    @foreach($characters as $char)
                        <option value="{{ $char->id }}">
                            {{ $char->given_name }} (ID: {{ $char->id }}) - Nv {{ $char->level }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="char-details" class="info-grid" style="display:none; margin-top:10px;">
                <div class="info-item">
                    <div class="info-label">Nome</div>
                    <div class="info-value" id="detail_name">-</div>
                </div>
                <div class="info-item">
                    <div class="info-label">ID</div>
                    <div class="info-value" id="detail_id">-</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Nível</div>
                    <div class="info-value" id="detail_level">-</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Classe</div>
                    <div class="info-value" id="detail_class">-</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Raça</div>
                    <div class="info-value" id="detail_race">-</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Gênero</div>
                    <div class="info-value" id="detail_gender">-</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Status</div>
                    <div class="info-value" id="detail_status">-</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Gold</div>
                    <div class="info-value" id="detail_gold">-</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Criado em</div>
                    <div class="info-value" id="detail_created">-</div>
                </div>
            </div>

            <div class="form-group">
                <label for="price">Preço (R$)</label>
                <input type="number" id="price" name="price" class="form-control" step="0.01" min="0.01" required />
            </div>

            <div class="form-group">
                <label for="description">Descrição (opcional)</label>
                <textarea id="description" name="description" class="form-control" rows="3" placeholder="Informações adicionais"></textarea>
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-success">Confirmar Venda</button>
                <a href="{{ route('user.character-sales') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
    (function(){
        const select = document.getElementById('character_id');
        const box = document.getElementById('char-details');
        const el = (id) => document.getElementById(id);

        // Mapas de classes do Grand Fantasia
        const CLASS_MAP = {
            // CLASSE PADRÃO
            0: 'Novato',

            // LUTADOR
            1: 'Lutador', 2: 'Guerreiro', 3: 'Berseker', 17: 'Titã', 32: 'Cavaleiro da Morte', 40: 'Cavaleiro da Morte',
            4: 'Paladino', 18: 'Templário', 33: 'Cavaleiro Real', 41: 'Cavaleiro Sagrado',

            // CAÇADOR
            5: 'Caçador', 6: 'Arqueiro', 7: 'Ranger', 19: 'Franc Atirador', 34: 'Mercenário', 42: 'Predador',
            8: 'Assassino', 20: 'Siricário Sombrio', 35: 'Ninja', 40: 'Shinobi',

            // ACÓLITO
            9: 'Acólito', 10: 'Sacerdote', 11: 'Clérigo', 21: 'Profeta', 36: 'Mensageiro Divino', 44: 'Arcanjo',
            12: 'Sábio', 22: 'Místico', 37: 'Xamã', 45: 'Druida',

            // BRUXO
            13: 'Bruxo', 14: 'Mago', 15: 'Feiticeiro', 23: 'Arquimago', 38: 'Arcanjo', 46: 'Bruxo',
            16: 'Necromante', 24: 'Demólogo', 39: 'Emissário dos Mortos', 47: 'Shinigami',

            // MAQUINISTA
            25: 'Maquinista Aprendiz', 26: 'Maquinista', 27: 'Agressor', 29: 'Prime', 48: 'Megatron', 50: 'Ômega',
            28: 'Demolidor', 30: 'Optimus', 49: 'Galvatron', 51: 'Titã Celeste',

            // VIAJANTE
            52: 'Viajante', 53: 'Nômade', 54: 'Espadachim', 56: 'Samurai', 58: 'Ronin', 60: 'Mestre Dimensional',
            55: 'Ilusionista', 57: 'Augure', 59: 'Oráculo', 61: 'Cronos'
        };
        const RACE_MAP = { 1: 'Humano', 2: 'Kindred', 3: 'Zumi', 4: 'Anuran', 5: 'Ursun' };
        const GENDER_MAP = { 0: 'Masculino', 1: 'Feminino' };

        // Dados dos personagens injetados pelo servidor
        const CHAR_DATA = {!! json_encode($characters->mapWithKeys(function($c){
            return [$c->id => [
                'id' => $c->id,
                'name' => $c->given_name,
                'level' => $c->level,
                'class_id' => $c->class_id,
                'race_id' => $c->race_id,
                'gender_id' => $c->gender_id,
                'status' => $c->is_online ? 'Online' : 'Offline',
                'gold_html' => $c->formatted_gold,
                'created_at' => optional($c->create_time)->format('d/m/Y H:i')
            ]];
        })) !!};

        function updateDetails() {
            const id = select.value;
            if (!id || !CHAR_DATA[id]) {
                box.style.display = 'none';
                return;
            }
            const d = CHAR_DATA[id];
            box.style.display = 'grid';
            el('detail_name').textContent = d.name || '-';
            el('detail_id').textContent = d.id || '-';
            el('detail_level').textContent = d.level ?? '-';
            el('detail_class').textContent = CLASS_MAP[d.class_id] || (d.class_id ?? '-');
            el('detail_race').textContent = RACE_MAP[d.race_id] || (d.race_id ?? '-');
            el('detail_gender').textContent = GENDER_MAP[d.gender_id] || (d.gender_id ?? '-');
            el('detail_status').textContent = d.status || '-';
            // Gold contém HTML com ícones; renderizamos com segurança
            el('detail_gold').innerHTML = d.gold_html || '-';
            el('detail_created').textContent = d.created_at || '-';
        }

        select.addEventListener('change', updateDetails);
        // Inicialização caso já venha selecionado
        updateDetails();
    })();
</script>
@endsection


