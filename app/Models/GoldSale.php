<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoldSale extends Model
{
    protected $fillable = [
        'character_id',
        'character_name',
        'account_id',
        'account_name',
        'gold_amount',
        'price_per_gold',
        'total_price',
        'currency',
        'status',
        'gold_verified',
        'sync_attempted_at',
        'description',
        'buyer_account_id',
        'buyer_account_name',
        'sold_at'
    ];

    protected $casts = [
        'gold_amount' => 'integer',
        'gold_verified' => 'integer',
        'price_per_gold' => 'decimal:2',
        'total_price' => 'decimal:2',
        'sync_attempted_at' => 'datetime',
        'sold_at' => 'datetime'
    ];

    // Relacionamento com PlayerCharacter
    public function character()
    {
        return $this->belongsTo(PlayerCharacter::class, 'character_id', 'id');
    }

    // Relacionamento com Account
    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id', 'id');
    }

    // Scope para vendas ativas
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // Scope para vendas pendentes (aguardando sincronização)
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // Scope para vendas de uma conta específica
    public function scopeForAccount($query, $accountId)
    {
        return $query->where('account_id', $accountId);
    }

    // Método para verificar se o gold está sincronizado
    public function isGoldSynchronized()
    {
        if (!$this->gold_verified) {
            return false;
        }

        $character = $this->character;
        if (!$character) {
            return false;
        }

        // Verificar se o gold atual do personagem é suficiente
        return $character->gold >= $this->gold_amount;
    }

    // Método para tentar sincronizar o gold
    public function attemptSync()
    {
        $this->sync_attempted_at = now();
        $this->save();

        $character = $this->character;
        if (!$character) {
            return false;
        }

        // Verificar se o personagem tem gold suficiente
        if ($character->gold >= $this->gold_amount) {
            // Remover gold do personagem
            $character->gold -= $this->gold_amount;
            $character->save();

            // Atualizar status para ativo
            $this->status = 'active';
            $this->gold_verified = $character->gold;
            $this->save();

            return true;
        }

        return false;
    }

    // Accessor para formatação do gold
    public function getFormattedGoldAttribute()
    {
        $gold = floor($this->gold_amount / 10000);
        $silver = floor(($this->gold_amount % 10000) / 100);
        $bronze = $this->gold_amount % 100;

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

    // Accessor para status formatado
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

    // Accessor para preço formatado
    public function getFormattedPriceAttribute()
    {
        return 'R$ ' . number_format($this->total_price, 2, ',', '.');
    }
}
