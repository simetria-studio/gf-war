<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\GoldSale;
use App\Models\PlayerCharacter;
use App\Models\Account;

class GoldSaleController extends Controller
{
    public function __construct()
    {
        // Middleware será aplicado nas rotas
    }

    private function checkAuth()
    {
        if (!session('logged_in')) {
            return redirect()->route('login');
        }
        return null;
    }

    // Listar gold à venda
    public function index()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $account = Account::find(session('user_id'));
        $characters = PlayerCharacter::forAccount($account->id)->active()->get();

        // Buscar todas as vendas do usuário (incluindo pendentes)
        $mySales = GoldSale::forAccount($account->id)
                              ->orderBy('created_at', 'desc')
                              ->get();

        // Buscar todas as vendas ativas (para marketplace)
        $allSales = GoldSale::active()
                           ->with(['character', 'account'])
                           ->orderBy('created_at', 'desc')
                           ->paginate(20);

        return view('user.gold-sales', compact('characters', 'mySales', 'allSales'));
    }

    // Mostrar formulário para vender gold
    public function create()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $account = Account::find(session('user_id'));
        $characters = PlayerCharacter::forAccount($account->id)
                                    ->active()
                                    ->where('gold', '>', 0)
                                    ->get();

        return view('user.sell-gold', compact('characters'));
    }

    // Processar venda de gold
    public function store(Request $request)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $request->validate([
            'character_id' => 'required|integer',
            'gold_amount' => 'required|integer|min:1',
            'price_per_gold' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:500'
        ]);

        $account = Account::find(session('user_id'));

        // Verificar se o personagem pertence ao usuário
        $character = PlayerCharacter::where('id', $request->character_id)
                                   ->where('account_id', $account->id)
                                   ->first();

        if (!$character) {
            return redirect()->back()->with('error', 'Personagem não encontrado!');
        }

        // Converter gold para copper
        $goldInCopper = $request->gold_amount * 10000;

        // Verificar se o personagem tem gold suficiente
        if ($character->gold < $goldInCopper) {
            return redirect()->back()->with('error', 'Personagem não possui gold suficiente!');
        }

        // Calcular preço total
        $totalPrice = $request->gold_amount * $request->price_per_gold;

        try {
            DB::beginTransaction();

            // Criar registro de venda com status "pending"
            $goldSale = GoldSale::create([
                'character_id' => $character->id,
                'character_name' => $character->given_name,
                'account_id' => $account->id,
                'account_name' => $account->username,
                'gold_amount' => $goldInCopper,
                'price_per_gold' => $request->price_per_gold,
                'total_price' => $totalPrice,
                'currency' => 'BRL',
                'status' => 'pending',
                'description' => $request->description
            ]);

            // Tentar sincronizar imediatamente
            $syncResult = $goldSale->attemptSync();

            DB::commit();

            if ($syncResult) {
                return redirect()->route('user.gold-sales')->with('success',
                    'Gold colocado à venda com sucesso! ' .
                    number_format($request->gold_amount) . ' ouro por R$ ' .
                    number_format($totalPrice, 2, ',', '.') .
                    ' (Gold removido do personagem)'
                );
            } else {
                return redirect()->route('user.gold-sales')->with('warning',
                    'Venda criada com sucesso! ' .
                    number_format($request->gold_amount) . ' ouro por R$ ' .
                    number_format($totalPrice, 2, ',', '.') .
                    '<br><small>⚠️ Gold será removido quando o servidor sincronizar. Faça logout/login no jogo para acelerar o processo.</small>'
                );
            }

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Erro ao colocar gold à venda: ' . $e->getMessage());
        }
    }

    // Cancelar venda de gold
    public function cancel($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $account = Account::find(session('user_id'));

        $goldSale = GoldSale::where('id', $id)
                           ->where('account_id', $account->id)
                           ->whereIn('status', ['pending', 'active'])
                           ->first();

        if (!$goldSale) {
            return redirect()->back()->with('error', 'Venda não encontrada ou já processada!');
        }

        try {
            DB::beginTransaction();

            // Se a venda estava ativa, devolver gold para o personagem
            if ($goldSale->status === 'active') {
                $character = PlayerCharacter::find($goldSale->character_id);
                if ($character) {
                    $character->gold += $goldSale->gold_amount;
                    $character->save();
                }
            }

            // Cancelar venda
            $goldSale->status = 'cancelled';
            $goldSale->save();

            DB::commit();

            if ($goldSale->status === 'active') {
                return redirect()->route('user.gold-sales')->with('success', 'Venda cancelada e gold devolvido ao personagem!');
            } else {
                return redirect()->route('user.gold-sales')->with('success', 'Venda cancelada! (Gold não havia sido removido ainda)');
            }

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Erro ao cancelar venda: ' . $e->getMessage());
        }
    }

    // Comprar gold (funcionalidade futura)
    public function buy($id)
    {
        // Implementar lógica de compra futuramente
        return redirect()->back()->with('info', 'Funcionalidade de compra será implementada em breve!');
    }

    // Tentar sincronizar vendas pendentes
    public function syncPending()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $account = Account::find(session('user_id'));
        $pendingSales = GoldSale::forAccount($account->id)->pending()->get();

        $syncedCount = 0;
        $failedCount = 0;

        foreach ($pendingSales as $sale) {
            if ($sale->attemptSync()) {
                $syncedCount++;
            } else {
                $failedCount++;
            }
        }

        if ($syncedCount > 0) {
            return redirect()->route('user.gold-sales')->with('success',
                "Sincronização concluída! {$syncedCount} venda(s) ativada(s). " .
                ($failedCount > 0 ? "{$failedCount} ainda pendente(s)." : "")
            );
        } else {
            return redirect()->route('user.gold-sales')->with('warning',
                "Nenhuma venda pôde ser sincronizada. Faça logout/login no jogo para sincronizar o gold."
            );
        }
    }

    // Debug: Verificar estado atual do sistema
    public function debug()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $account = Account::find(session('user_id'));
        $characters = PlayerCharacter::forAccount($account->id)->active()->get();
        $mySales = GoldSale::forAccount($account->id)->orderBy('created_at', 'desc')->get();

        $debugInfo = [
            'user_id' => session('user_id'),
            'username' => session('username'),
            'account_id' => $account->id,
            'characters_count' => $characters->count(),
            'sales_count' => $mySales->count(),
            'pending_sales' => $mySales->where('status', 'pending')->count(),
            'active_sales' => $mySales->where('status', 'active')->count(),
            'characters' => $characters->map(function($char) {
                return [
                    'id' => $char->id,
                    'name' => $char->given_name,
                    'gold' => $char->gold,
                    'formatted_gold' => $char->formatted_gold
                ];
            }),
            'sales' => $mySales->map(function($sale) {
                return [
                    'id' => $sale->id,
                    'character_name' => $sale->character_name,
                    'gold_amount' => $sale->gold_amount,
                    'status' => $sale->status,
                    'sync_attempted_at' => $sale->sync_attempted_at ? $sale->sync_attempted_at->format('d/m/Y H:i:s') : null,
                    'created_at' => $sale->created_at->format('d/m/Y H:i:s')
                ];
            })
        ];

        return response()->json($debugInfo, 200, [], JSON_PRETTY_PRINT);
    }
}
