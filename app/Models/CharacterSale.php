<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CharacterSale extends Model
{
    protected $fillable = [
        'character_id',
        'character_name',
        'account_id',
        'account_name',
        'level',
        'class_id',
        'price',
        'currency',
        'status',
        'description',
        'buyer_account_id',
        'buyer_account_name',
        'sold_at',
        'sync_attempted_at'
    ];

    protected $casts = [
        'level' => 'integer',
        'class_id' => 'integer',
        'price' => 'decimal:2',
        'sold_at' => 'datetime',
        'sync_attempted_at' => 'datetime'
    ];

    public function character()
    {
        return $this->belongsTo(PlayerCharacter::class, 'character_id', 'id');
    }

    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id', 'id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeForAccount($query, $accountId)
    {
        return $query->where('account_id', $accountId);
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending' => '<span class="badge badge-warning">⏳ Pendente</span>',
            'active' => '<span class="badge badge-success">✅ Ativo</span>',
            'sold' => '<span class="badge badge-primary">💰 Vendido</span>',
            'cancelled' => '<span class="badge badge-danger">❌ Cancelado</span>',
            default => '<span class="badge badge-secondary">❓ Desconhecido</span>'
        };
    }

    public function getFormattedPriceAttribute()
    {
        return 'R$ ' . number_format($this->price, 2, ',', '.');
    }

    public function getClassNameAttribute()
    {
        $classMap = [
            // CLASSE PADRÃO
            0 => 'Novato',

            // LUTADOR
            1 => 'Lutador', 2 => 'Guerreiro', 3 => 'Berseker', 17 => 'Titã', 32 => 'Cavaleiro da Morte', 40 => 'Cavaleiro da Morte',
            4 => 'Paladino', 18 => 'Templário', 33 => 'Cavaleiro Real', 41 => 'Cavaleiro Sagrado',

            // CAÇADOR
            5 => 'Caçador', 6 => 'Arqueiro', 7 => 'Ranger', 19 => 'Franc Atirador', 34 => 'Mercenário', 42 => 'Predador',
            8 => 'Assassino', 20 => 'Siricário Sombrio', 35 => 'Ninja', 40 => 'Shinobi',

            // ACÓLITO
            9 => 'Acólito', 10 => 'Sacerdote', 11 => 'Clérigo', 21 => 'Profeta', 36 => 'Mensageiro Divino', 44 => 'Arcanjo',
            12 => 'Sábio', 22 => 'Místico', 37 => 'Xamã', 45 => 'Druida',

            // BRUXO
            13 => 'Bruxo', 14 => 'Mago', 15 => 'Feiticeiro', 23 => 'Arquimago', 38 => 'Arcanjo', 46 => 'Bruxo',
            16 => 'Necromante', 24 => 'Demólogo', 39 => 'Emissário dos Mortos', 47 => 'Shinigami',

            // MAQUINISTA
            25 => 'Maquinista Aprendiz', 26 => 'Maquinista', 27 => 'Agressor', 29 => 'Prime', 48 => 'Megatron', 50 => 'Ômega',
            28 => 'Demolidor', 30 => 'Optimus', 49 => 'Galvatron', 51 => 'Titã Celeste',

            // VIAJANTE
            52 => 'Viajante', 53 => 'Nômade', 54 => 'Espadachim', 56 => 'Samurai', 58 => 'Ronin', 60 => 'Mestre Dimensional',
            55 => 'Ilusionista', 57 => 'Augure', 59 => 'Oráculo', 61 => 'Cronos'
        ];

        return $classMap[$this->class_id] ?? 'Classe ' . $this->class_id;
    }
}


