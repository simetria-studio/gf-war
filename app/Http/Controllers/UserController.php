<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Account;
use App\Models\TbUser;
use App\Models\PlayerCharacter;

class UserController extends Controller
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

    public function dashboard()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $account = Account::find(session('user_id'));
        $tbUser = TbUser::where('idnum', session('user_id'))->first();

        // Buscar personagens da conta logada
        $characters = PlayerCharacter::forAccount($account->id)
                                    ->active()
                                    ->orderBy('level', 'desc')
                                    ->orderBy('create_time', 'desc')
                                    ->get();

        // Estatísticas do usuário
        $stats = [
            'account_id' => $account->id,
            'username' => $account->username,
            'realname' => $account->realname,
            'email' => $account->email,
            'state' => $account->state,
            'worldserver' => $account->worldserver,
            'char_max_num' => $account->char_max_num,
            'use_charpassword' => $account->use_charpassword,
            'regdate' => $tbUser ? $tbUser->regdate : null,
            'lastlogindate' => $tbUser ? $tbUser->lastlogindate : null,
            'clientip' => $tbUser ? $tbUser->clientip : null,
            'status' => $tbUser ? $tbUser->status : null,
            'total_characters' => $characters->count(),
            'online_characters' => $characters->where('is_online', true)->count(),
            'highest_level' => $characters->max('level') ?? 0,
            'total_gold' => $characters->sum('gold'),
            'formatted_total_gold' => $this->formatTotalGold($characters->sum('gold'))
        ];

        return view('user.dashboard', compact('account', 'tbUser', 'stats', 'characters'));
    }

    public function profile()
    {
        $account = Account::find(session('user_id'));
        $tbUser = TbUser::where('idnum', session('user_id'))->first();

        return view('user.profile', compact('account', 'tbUser'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'realname' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'current_password' => 'required|string',
            'new_password' => 'nullable|string|min:1'
        ]);

        $account = Account::find(session('user_id'));

        // Verificar senha atual
        if (md5($request->input('current_password')) !== $account->password) {
            return redirect()->back()->with('error', 'Senha atual incorreta!');
        }

        try {
            DB::beginTransaction();

            // Atualizar dados básicos
            $account->realname = $request->input('realname', $account->realname);
            $account->email = $request->input('email', $account->email);

            // Atualizar senha se fornecida
            if ($request->filled('new_password')) {
                $newPwdMd5 = md5($request->input('new_password'));
                $account->password = $newPwdMd5;

                // Atualizar no tb_user também
                $tbUser = TbUser::where('idnum', $account->id)->first();
                if ($tbUser) {
                    $tbUser->password = $newPwdMd5;
                    $tbUser->pwd = $newPwdMd5;
                    $tbUser->save();
                }
            }

            $account->save();

            // Atualizar sessão
            session([
                'realname' => $account->realname,
                'email' => $account->email
            ]);

            DB::commit();

            return redirect()->route('user.profile')->with('success', 'Perfil atualizado com sucesso!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Erro ao atualizar perfil: ' . $e->getMessage());
        }
    }

    public function characters()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $account = Account::find(session('user_id'));

        // Buscar todos os personagens da conta
        $characters = PlayerCharacter::forAccount($account->id)
                                    ->active()
                                    ->orderBy('level', 'desc')
                                    ->orderBy('create_time', 'desc')
                                    ->get();

        // Informações da conta relacionadas a personagens
        $charInfo = [
            'char_max_num' => $account->char_max_num,
            'use_charpassword' => $account->use_charpassword,
            'charpassword' => $account->charpassword
        ];

        return view('user.characters', compact('account', 'charInfo', 'characters'));
    }

    public function settings()
    {
        $account = Account::find(session('user_id'));

        return view('user.settings', compact('account'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'charpassword' => 'nullable|string|max:255',
            'use_charpassword' => 'boolean'
        ]);

        try {
            $account = Account::find(session('user_id'));

            $account->charpassword = $request->input('charpassword', '');
            $account->use_charpassword = $request->boolean('use_charpassword');

            $account->save();

            return redirect()->route('user.settings')->with('success', 'Configurações atualizadas com sucesso!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao atualizar configurações: ' . $e->getMessage());
        }
    }

    public function history()
    {
        $account = Account::find(session('user_id'));
        $tbUser = TbUser::where('idnum', session('user_id'))->first();

        $history = [
            'regdate' => $tbUser ? $tbUser->regdate : null,
            'lastlogindate' => $tbUser ? $tbUser->lastlogindate : null,
            'clientip' => $tbUser ? $tbUser->clientip : null,
            'updatetime' => $tbUser ? $tbUser->updatetime : null,
            'health_online_time' => $account->health_online_time,
            'health_offline_time' => $account->health_offline_time,
            'last_save_health_time' => $account->last_save_health_time
        ];

        return view('user.history', compact('account', 'tbUser', 'history'));
    }

    // Método para formatar gold total com ícones
    private function formatTotalGold($copper)
    {
        $gold = floor($copper / 10000);
        $silver = floor(($copper % 10000) / 100);
        $bronze = $copper % 100;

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
}
