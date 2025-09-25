<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\CharacterSale;
use App\Models\PlayerCharacter;
use App\Models\Account;
use App\Models\InventoryItem;

class CharacterSaleController extends Controller
{
    private function checkAuth()
    {
        if (!session('logged_in')) {
            return redirect()->route('login');
        }
        return null;
    }

    public function index()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $account = Account::find(session('user_id'));
        $characters = PlayerCharacter::forAccount($account->id)->active()->get();
        $mySales = CharacterSale::forAccount($account->id)->orderBy('created_at', 'desc')->get();
        $allSales = CharacterSale::active()->with(['character', 'account'])->orderBy('created_at', 'desc')->paginate(20);

        return view('user.character-sales', compact('characters', 'mySales', 'allSales'));
    }

    public function create()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $account = Account::find(session('user_id'));
        $characters = PlayerCharacter::forAccount($account->id)->active()->get();

        return view('user.sell-character', compact('characters'));
    }

    public function store(Request $request)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $request->validate([
            'character_id' => 'required|integer',
            'price' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:500'
        ]);

        $account = Account::find(session('user_id'));

        // Verificar personagem pertence à conta
        $character = PlayerCharacter::where('id', $request->character_id)
            ->where('account_id', $account->id)
            ->first();

        if (!$character) {
            return redirect()->back()->with('error', 'Personagem não encontrado!');
        }

        try {
            DB::beginTransaction();

            CharacterSale::create([
                'character_id' => $character->id,
                'character_name' => $character->given_name,
                'account_id' => $account->id,
                'account_name' => $account->username,
                'level' => $character->level,
                'class_id' => $character->class_id,
                'price' => $request->price,
                'currency' => 'BRL',
                'status' => 'active',
                'description' => $request->description,
            ]);

            DB::commit();

            return redirect()->route('user.character-sales')->with('success', 'Personagem colocado à venda com sucesso!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Erro ao colocar personagem à venda: ' . $e->getMessage());
        }
    }

    public function cancel($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $account = Account::find(session('user_id'));

        $sale = CharacterSale::where('id', $id)
            ->where('account_id', $account->id)
            ->whereIn('status', ['active', 'pending'])
            ->first();

        if (!$sale) {
            return redirect()->back()->with('error', 'Venda não encontrada ou já processada!');
        }

        $sale->status = 'cancelled';
        $sale->save();

        return redirect()->route('user.character-sales')->with('success', 'Venda de personagem cancelada!');
    }

    public function buy($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $account = Account::find(session('user_id'));
        $sale = CharacterSale::where('id', $id)
                            ->where('status', 'active')
                            ->where('account_id', '!=', $account->id) // Não pode comprar próprio personagem
                            ->first();

        if (!$sale) {
            return redirect()->back()->with('error', 'Venda não encontrada, não disponível ou você está tentando comprar seu próprio personagem!');
        }

        try {
            DB::beginTransaction();

            // Verificar se o personagem ainda existe e pertence ao vendedor
            $character = PlayerCharacter::where('id', $sale->character_id)
                                       ->where('account_id', $sale->account_id)
                                       ->first();

            if (!$character) {
                return redirect()->back()->with('error', 'Personagem não encontrado ou já vendido!');
            }

            // Transferir personagem para o comprador
            $character->account_id = $account->id;
            $character->account_name = $account->username;
            $character->save();

            // Atualizar venda
            $sale->status = 'sold';
            $sale->buyer_account_id = $account->id;
            $sale->buyer_account_name = $account->username;
            $sale->sold_at = now();
            $sale->save();

            DB::commit();

            return redirect()->route('user.character-sales')->with('success',
                'Personagem "' . $sale->character_name . '" comprado com sucesso! ' .
                'O personagem foi transferido para sua conta.'
            );

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Erro ao comprar personagem: ' . $e->getMessage());
        }
    }

    /**
     * API para obter inventário de um personagem
     */
    public function getInventory($characterId)
    {
        try {
            // Buscar itens do inventário 1
            $inventory1 = DB::connection('pgsql_gs')
                ->table('inventory1')
                ->where('player_id', $characterId)
                ->get();

            // Buscar itens do inventário 2
            $inventory2 = DB::connection('pgsql_gs')
                ->table('inventory2')
                ->where('player_id', $characterId)
                ->get();
            // Combinar os inventários
            $allItems = $inventory1->concat($inventory2);

            // Remover duplicações baseado no item_id (manter apenas o primeiro)
            $uniqueItems = $allItems->unique('item_id');

            // Carregar informações dos itens
            $itemsWithInfo = [];
            foreach ($uniqueItems as $item) {
                $itemInfo = $this->getItemInfoFromDatabase($item->item_id);
                $itemType = $this->getItemType($item->item_id);

                $itemsWithInfo[] = [
                    'id' => $item->id,
                    'item_id' => $item->item_id,
                    'durability' => $item->durability,
                    'cur_maxdurability' => $item->cur_maxdurability,
                    'bind' => $item->bind,
                    'identify' => $item->identify,
                    'loc' => $item->loc,
                    'name' => $itemInfo ? $itemInfo['name'] : "Item {$item->item_id}",
                    'icon_id' => $itemInfo ? $itemInfo['icon_id'] : $this->getGenericIcon($itemType),
                    'icon_path' => $itemInfo ? "/UI/{$itemInfo['icon_id']}.png" : $this->getGenericIconPath($itemType),
                    'type' => $itemType
                ];
            }
            return response()->json([
                'success' => true,
                'items' => $itemsWithInfo,
                'total' => count($itemsWithInfo)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erro ao carregar inventário: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obter informações do item (tabela items_icon + arquivo local_icon.txt como fallback)
     */
    private function getItemInfoFromDatabase($itemId)
    {
        static $itemCache = [];

        if (isset($itemCache[$itemId])) {
            return $itemCache[$itemId];
        }

        // Primeiro, tentar buscar na tabela items_icon
        try {
            $item = DB::connection('pgsql_gs')
                ->table('items_icon')
                ->where('item_id', $itemId)
                ->first();
                \Log::info([$item]);

            if ($item) {
                $itemCache[$itemId] = [
                    'item_id' => $item->item_id,
                    'icon_id' => $item->icon,
                    'name' => "Item {$item->item_id}"
                ];
                return $itemCache[$itemId];
            
            }
        } catch (\Exception $e) {
            \Log::error('Erro ao buscar item na tabela items_icon: ' . $e->getMessage());
        }

        // Se não encontrou na tabela, tentar no arquivo local_icon.txt
        $itemFromFile = $this->getItemInfoFromFile($itemId);
        if ($itemFromFile) {
            $itemCache[$itemId] = $itemFromFile;
            return $itemCache[$itemId];
        }

        // Se não encontrou em lugar nenhum, retornar null
        $itemCache[$itemId] = null;
        return null;
    }

    /**
     * Obter informações do item do arquivo local_icon.txt (fallback)
     */
    private function getItemInfoFromFile($itemId)
    {
        static $fileCache = [];

        if (isset($fileCache[$itemId])) {
            return $fileCache[$itemId];
        }

        $filePath = public_path('local_icon.txt');

        if (!file_exists($filePath)) {
            $fileCache[$itemId] = null;
            return null;
        }

        $handle = fopen($filePath, 'r');
        if (!$handle) {
            $fileCache[$itemId] = null;
            return null;
        }

        while (($line = fgets($handle)) !== false) {
            $parts = explode('|', trim($line));
            if (count($parts) >= 4 && $parts[1] == $itemId) {
                $fileCache[$itemId] = [
                    'id' => $parts[0],
                    'item_id' => $parts[1],
                    'icon_id' => $parts[2],
                    'name' => $parts[3]
                ];
                fclose($handle);
                return $fileCache[$itemId];
            }
        }

        fclose($handle);
        $fileCache[$itemId] = null;
        return null;
    }

    /**
     * Determinar o tipo de item baseado no item_id
     */
    private function getItemType($itemId)
    {
        if ($itemId >= 40000 && $itemId < 50000) return 'weapon';
        if ($itemId >= 30000 && $itemId < 40000) return 'armor';
        if ($itemId >= 20000 && $itemId < 30000) return 'accessory';
        if ($itemId >= 10000 && $itemId < 20000) return 'consumable';
        if ($itemId >= 50000 && $itemId < 60000) return 'material';
        return 'other';
    }

    /**
     * Obter ícone genérico baseado no tipo
     */
    private function getGenericIcon($type)
    {
        $icons = [
            'weapon' => 'A00001', // Ícone genérico de arma
            'armor' => 'A00002',  // Ícone genérico de armadura
            'accessory' => 'A00003', // Ícone genérico de acessório
            'consumable' => 'A00004', // Ícone genérico de consumível
            'material' => 'A00005', // Ícone genérico de material
            'other' => 'A00001' // Ícone padrão
        ];

        return $icons[$type] ?? 'A00001';
    }

    /**
     * Obter caminho do ícone genérico
     */
    private function getGenericIconPath($type)
    {
        $icon = $this->getGenericIcon($type);
        return "/UI/{$icon}.png";
    }
}


