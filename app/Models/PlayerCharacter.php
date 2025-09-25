<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlayerCharacter extends Model
{
    protected $connection = 'pgsql_gs'; // Conexão para o banco gf_gs
    protected $table = 'player_characters';

    // Definir a chave primária
    protected $primaryKey = 'id';
    public $incrementing = false; // id não é auto-incrementável

    protected $fillable = [
        'id',
        'given_name',
        'node_id',
        'x',
        'y',
        'z',
        'face_dir',
        'class_id',
        'race_id',
        'gender_id',
        'hair',
        'face',
        'hair_color',
        'skin_color',
        'level',
        'exp',
        'skill_point',
        'hp',
        'max_hp',
        'mp',
        'max_mp',
        'combo_point',
        'gold',
        'flags',
        'quit',
        'account_id',
        'account_name',
        'privilege',
        'family_id',
        'revive_area_id',
        'expbonus_gettime',
        'last_saving_time',
        'current_level_time',
        'channel_limit',
        'login_time_limit',
        'create_time',
        'deleted_time',
        'reputation',
        'expand_storage_cnt',
        'last_normal_area_id',
        'note',
        'present_exploit',
        'total_exploit',
        'rank',
        'bank_duedate_1',
        'bank_duedate_2',
        'bank_duedate_3',
        'bank_duedate_4',
        'crystal',
        'appellation',
        'new_mail',
        'add_family_time',
        'spell_card_ground',
        'spell_card_moon',
        'spell_card_star',
        'spell_card_sun',
        'spell_card_ground2',
        'spell_card_moon2',
        'spell_card_star2',
        'spell_card_sun2',
        'family_msgboard_state',
        'spell_card_attr',
        'max_aa_point',
        'aa_point',
        'aa_exp',
        'aa_rate',
        'self_comment',
        'family_comment',
        'family_contribution_point',
        'recommended_events_time',
        'lover_id',
        'given_name_change',
        'elf_bot',
        'marked_point',
        'marked_point_id',
        'society_option',
        'lucky_bar_money',
        'eqtrain_item_id',
        'lottery_go_reward_1',
        'lottery_go_reward_2',
        'lottery_go_reward_3',
        'isle_bank_duedate_1',
        'isle_bank_duedate_2',
        'isle_bank_duedate_3',
        'isle_bank_duedate_4',
        'collection_ability',
        'postfix',
        'guess_point',
        'guess_answers',
        'recommended_events_lv',
        'recommended_events_star',
        're_star_buy_count',
        're_reward_id',
        'ride_train_item_id',
        'gladiator_last_update_time',
        'gladiator_count',
        'race_team_id',
        'interim_race_team_id',
        'arena_point',
        'upanishad_1',
        'upanishad_2',
        'upanishad_3',
        'upanishad_4',
        'select_upanishad',
        'equip_ride_item_id',
        'daily_update_time',
        'num_hello',
        'hello_enable',
        'greetings',
        'rebirth_count',
        'rebirth_score',
        'rebirth_last_class',
        'rebirth_last_level',
        'rebirth_front_score',
        'rebirth_store_exp',
        'equip_chair_item_id',
        'appellation_top1',
        'appellation_top2',
        'appellation_top3',
        'elf_temple_team_id',
        'equip_crystal_combo_item_id',
        'elftablet_level',
        'elftablet_exp',
        'elftablet_combo_1',
        'elftablet_combo_2',
        'elftablet_combo_3',
        'elftablet_combo_4',
        'elftablet_combo_5',
        'ban_reason'
    ];

    protected $casts = [
        'id' => 'integer',
        'node_id' => 'integer',
        'x' => 'float',
        'y' => 'float',
        'z' => 'float',
        'face_dir' => 'float',
        'class_id' => 'integer',
        'race_id' => 'integer',
        'gender_id' => 'integer',
        'hair' => 'integer',
        'face' => 'integer',
        'hair_color' => 'integer',
        'skin_color' => 'integer',
        'level' => 'integer',
        'exp' => 'integer',
        'skill_point' => 'integer',
        'hp' => 'integer',
        'max_hp' => 'integer',
        'mp' => 'integer',
        'max_mp' => 'integer',
        'combo_point' => 'integer',
        'gold' => 'integer',
        'quit' => 'boolean',
        'account_id' => 'integer',
        'privilege' => 'integer',
        'family_id' => 'integer',
        'revive_area_id' => 'integer',
        'expbonus_gettime' => 'integer',
        'last_saving_time' => 'integer',
        'current_level_time' => 'integer',
        'channel_limit' => 'integer',
        'deleted_time' => 'integer',
        'reputation' => 'integer',
        'expand_storage_cnt' => 'integer',
        'last_normal_area_id' => 'integer',
        'present_exploit' => 'integer',
        'total_exploit' => 'integer',
        'rank' => 'integer',
        'bank_duedate_1' => 'integer',
        'bank_duedate_2' => 'integer',
        'bank_duedate_3' => 'integer',
        'bank_duedate_4' => 'integer',
        'crystal' => 'integer',
        'appellation' => 'integer',
        'new_mail' => 'integer',
        'add_family_time' => 'integer',
        'spell_card_ground' => 'integer',
        'spell_card_moon' => 'integer',
        'spell_card_star' => 'integer',
        'spell_card_sun' => 'integer',
        'spell_card_ground2' => 'integer',
        'spell_card_moon2' => 'integer',
        'spell_card_star2' => 'integer',
        'spell_card_sun2' => 'integer',
        'family_msgboard_state' => 'integer',
        'spell_card_attr' => 'integer',
        'max_aa_point' => 'integer',
        'aa_point' => 'integer',
        'aa_exp' => 'integer',
        'aa_rate' => 'integer',
        'family_contribution_point' => 'integer',
        'recommended_events_time' => 'integer',
        'lover_id' => 'integer',
        'given_name_change' => 'integer',
        'elf_bot' => 'integer',
        'marked_point' => 'integer',
        'marked_point_id' => 'integer',
        'society_option' => 'integer',
        'lucky_bar_money' => 'integer',
        'eqtrain_item_id' => 'integer',
        'lottery_go_reward_1' => 'integer',
        'lottery_go_reward_2' => 'integer',
        'lottery_go_reward_3' => 'integer',
        'isle_bank_duedate_1' => 'integer',
        'isle_bank_duedate_2' => 'integer',
        'isle_bank_duedate_3' => 'integer',
        'isle_bank_duedate_4' => 'integer',
        'collection_ability' => 'integer',
        'guess_point' => 'integer',
        'guess_answers' => 'integer',
        'recommended_events_lv' => 'integer',
        'recommended_events_star' => 'integer',
        're_star_buy_count' => 'integer',
        're_reward_id' => 'integer',
        'ride_train_item_id' => 'integer',
        'gladiator_last_update_time' => 'integer',
        'gladiator_count' => 'integer',
        'race_team_id' => 'integer',
        'interim_race_team_id' => 'integer',
        'arena_point' => 'integer',
        'upanishad_1' => 'integer',
        'upanishad_2' => 'integer',
        'upanishad_3' => 'integer',
        'upanishad_4' => 'integer',
        'select_upanishad' => 'integer',
        'equip_ride_item_id' => 'integer',
        'daily_update_time' => 'integer',
        'num_hello' => 'integer',
        'hello_enable' => 'integer',
        'rebirth_count' => 'integer',
        'rebirth_score' => 'integer',
        'rebirth_last_class' => 'integer',
        'rebirth_last_level' => 'integer',
        'rebirth_front_score' => 'integer',
        'rebirth_store_exp' => 'integer',
        'equip_chair_item_id' => 'integer',
        'appellation_top1' => 'integer',
        'appellation_top2' => 'integer',
        'appellation_top3' => 'integer',
        'elf_temple_team_id' => 'integer',
        'equip_crystal_combo_item_id' => 'integer',
        'elftablet_level' => 'integer',
        'elftablet_exp' => 'integer',
        'elftablet_combo_1' => 'integer',
        'elftablet_combo_2' => 'integer',
        'elftablet_combo_3' => 'integer',
        'elftablet_combo_4' => 'integer',
        'elftablet_combo_5' => 'integer',
        'ban_reason' => 'integer',
        'create_time' => 'datetime',
        'login_time_limit' => 'datetime'
    ];

    public $timestamps = false; // Não usa timestamps automáticos

    // Relacionamento com Account
    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id', 'id');
    }

    // Scope para buscar personagens de uma conta específica
    public function scopeForAccount($query, $accountId)
    {
        return $query->where('account_id', $accountId);
    }

    // Scope para personagens não deletados
    public function scopeActive($query)
    {
        return $query->where('deleted_time', 0);
    }

    // Accessor para status online/offline
    public function getIsOnlineAttribute()
    {
        return strpos($this->flags, 'Online') !== false;
    }

    // Accessor para status do personagem
    public function getStatusAttribute()
    {
        if ($this->is_online) {
            return 'Online';
        } elseif ($this->quit) {
            return 'Offline';
        } else {
            return 'Desconectado';
        }
    }

    // Accessor para formatação de gold no formato do jogo
    public function getFormattedGoldAttribute()
    {
        return $this->formatGold($this->gold);
    }

    // Método para converter gold para formato ouro/prata/bronze com ícones
    public function formatGold($copper)
    {
        $gold = floor($copper / 10000); // 10000 copper = 1 gold
        $silver = floor(($copper % 10000) / 100); // 100 copper = 1 silver
        $bronze = $copper % 100; // resto é bronze

        $parts = [];

        if ($gold > 0) {
            $parts[] = '<span class="gold-coin">🪙 ' . number_format($gold) . '</span>';
        }

        if ($silver > 0) {
            $parts[] = '<span class="silver-coin">🪙 ' . $silver . '</span>';
        }

        if ($bronze > 0) {
            $parts[] = '<span class="bronze-coin">🪙 ' . $bronze . '</span>';
        }

        return empty($parts) ? '<span class="bronze-coin">🪙 0</span>' : implode(' ', $parts);
    }

    // Método para formato simples (sem HTML)
    public function formatGoldSimple($copper)
    {
        $gold = floor($copper / 10000);
        $silver = floor(($copper % 10000) / 100);
        $bronze = $copper % 100;

        $parts = [];

        if ($gold > 0) {
            $parts[] = number_format($gold) . ' ouro';
        }

        if ($silver > 0) {
            $parts[] = $silver . ' prata';
        }

        if ($bronze > 0) {
            $parts[] = $bronze . ' bronze';
        }

        return empty($parts) ? '0 bronze' : implode(' ', $parts);
    }

    // Accessor para gold simplificado (só ouro)
    public function getGoldOnlyAttribute()
    {
        return floor($this->gold / 10000);
    }

    // Accessor para prata
    public function getSilverAttribute()
    {
        return floor(($this->gold % 10000) / 100);
    }

    // Accessor para bronze
    public function getBronzeAttribute()
    {
        return $this->gold % 100;
    }

    // Accessor para formatação de experiência
    public function getFormattedExpAttribute()
    {
        return number_format($this->exp);
    }
}
