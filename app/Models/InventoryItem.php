<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    protected $connection = 'pgsql_gs';
    protected $table = 'inventory1'; // Usar inventory1 como padrão

    protected $fillable = [
        'id',
        'item_id',
        'durability',
        'maker',
        'rank',
        'identify',
        'magic',
        'embedded_amount',
        'embedded_id1',
        'embedded_id2',
        'embedded_id3',
        'embedded_id4',
        'embedded_id5',
        'embedded_id6',
        'create_time',
        'due_date',
        'container_index',
        'combo_id',
        'strengthen',
        'cur_maxdurability',
        'bind',
        'player_id',
        'loc',
        'lock_pwd',
        'unlock_time',
        'extra_combo_id1',
        'extra_combo_id2',
        'extra_combo_id3',
        'extra_combo_id4',
        'extra_combo_id5',
        'extra_combo_id6',
        'witchcraft',
        'train_type',
        'train_level',
        'train_exp',
        'ride_combo',
        'ride_star_level',
        'ride_point',
        'awake_level',
        'awake_potential',
        'awake_addition',
        'combo_rune_slot',
        'rune_combo_id1',
        'rune_combo_id2',
        'rune_combo_id3',
        'rune_combo_id4',
        'rune_combo_id5'
    ];

    public $timestamps = false;

    /**
     * Buscar itens de um personagem específico
     */
    public static function forPlayer($playerId)
    {
        $inventory1 = self::where('player_id', $playerId)->get();
        $inventory2 = DB::connection('pgsql_gs')->table('inventory2')->where('player_id', $playerId)->get();

        return $inventory1->concat($inventory2);
    }

    /**
     * Obter informações do item do arquivo local_icon.txt
     */
    public function getItemInfo()
    {
        $itemInfo = $this->getItemInfoFromFile($this->item_id);
        return $itemInfo;
    }

    /**
     * Obter ícone do item
     */
    public function getIconPath()
    {
        $itemInfo = $this->getItemInfo();
        if ($itemInfo && isset($itemInfo['icon_id'])) {
            return '/UI/' . $itemInfo['icon_id'] . '.png';
        }
        return '/UI/default.png'; // Ícone padrão
    }

    /**
     * Obter nome do item
     */
    public function getItemName()
    {
        $itemInfo = $this->getItemInfo();
        return $itemInfo ? $itemInfo['name'] : 'Item Desconhecido';
    }

    /**
     * Verificar se o item está identificado
     */
    public function isIdentified()
    {
        return $this->identify == 1;
    }

    /**
     * Verificar se o item está vinculado
     */
    public function isBound()
    {
        return $this->bind == 1;
    }

    /**
     * Obter informações do arquivo local_icon.txt
     */
    private function getItemInfoFromFile($itemId)
    {
        static $itemCache = [];

        if (isset($itemCache[$itemId])) {
            return $itemCache[$itemId];
        }

        $filePath = public_path('local_icon.txt');

        if (!file_exists($filePath)) {
            return null;
        }

        $handle = fopen($filePath, 'r');
        if (!$handle) {
            return null;
        }

        while (($line = fgets($handle)) !== false) {
            $parts = explode('|', trim($line));
            if (count($parts) >= 4 && $parts[1] == $itemId) {
                $itemCache[$itemId] = [
                    'id' => $parts[0],
                    'item_id' => $parts[1],
                    'icon_id' => $parts[2],
                    'name' => $parts[3]
                ];
                fclose($handle);
                return $itemCache[$itemId];
            }
        }

        fclose($handle);
        $itemCache[$itemId] = null;
        return null;
    }

    /**
     * Obter classe CSS baseada no tipo de item
     */
    public function getItemClass()
    {
        $itemInfo = $this->getItemInfo();
        if (!$itemInfo) {
            return 'item-unknown';
        }

        $name = strtolower($itemInfo['name']);

        if (strpos($name, 'weapon') !== false || strpos($name, 'sword') !== false || strpos($name, 'bow') !== false) {
            return 'item-weapon';
        } elseif (strpos($name, 'armor') !== false || strpos($name, 'helmet') !== false || strpos($name, 'boots') !== false) {
            return 'item-armor';
        } elseif (strpos($name, 'potion') !== false || strpos($name, 'heal') !== false) {
            return 'item-potion';
        } elseif (strpos($name, 'gem') !== false || strpos($name, 'crystal') !== false) {
            return 'item-gem';
        } else {
            return 'item-other';
        }
    }
}
