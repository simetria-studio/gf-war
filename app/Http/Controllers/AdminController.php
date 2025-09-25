<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Account;
use App\Models\TbUser;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Estatísticas gerais
        $totalAccounts = Account::count();
        $totalUsers = TbUser::count();

        // Contas recentes (últimos 10)
        $recentAccounts = Account::orderBy('id', 'desc')->limit(10)->get();

        // Estatísticas por banco
        $stats = [
            'gf_ls' => [
                'accounts' => Account::count(),
                'connection' => 'pgsql_ls'
            ],
            'gf_ms' => [
                'users' => TbUser::count(),
                'connection' => 'pgsql_ms'
            ]
        ];

        return view('admin.dashboard', compact('totalAccounts', 'totalUsers', 'recentAccounts', 'stats'));
    }

    public function users()
    {
        $users = Account::orderBy('id', 'desc')->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function userEdit($id)
    {
        $user = Account::findOrFail($id);
        $tbUser = TbUser::where('idnum', $id)->first();

        return view('admin.user-edit', compact('user', 'tbUser'));
    }

    public function userUpdate(Request $request, $id)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'realname' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'password' => 'nullable|string|min:1'
        ]);

        try {
            DB::beginTransaction();

            $user = Account::findOrFail($id);
            $tbUser = TbUser::where('idnum', $id)->first();

            // Atualizar dados básicos
            $user->username = $request->input('username');
            $user->realname = $request->input('realname', $user->realname);
            $user->email = $request->input('email', $user->email);

            // Atualizar senha se fornecida
            if ($request->filled('password')) {
                $pwdMd5 = md5($request->input('password'));
                $user->password = $pwdMd5;

                if ($tbUser) {
                    $tbUser->password = $pwdMd5;
                    $tbUser->pwd = $pwdMd5;
                    $tbUser->save();
                }
            }

            $user->save();

            DB::commit();

            return redirect()->route('admin.users')->with('success', 'Usuário atualizado com sucesso!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Erro ao atualizar usuário: ' . $e->getMessage());
        }
    }

    public function userDelete($id)
    {
        try {
            DB::beginTransaction();

            // Deletar da tabela accounts
            Account::where('id', $id)->delete();

            // Deletar da tabela tb_user
            TbUser::where('idnum', $id)->delete();

            DB::commit();

            return redirect()->route('admin.users')->with('success', 'Usuário deletado com sucesso!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Erro ao deletar usuário: ' . $e->getMessage());
        }
    }

    public function search(Request $request)
    {
        $query = $request->input('q');

        if (empty($query)) {
            return redirect()->route('admin.users');
        }

        $users = Account::where('username', 'like', "%{$query}%")
                        ->orWhere('realname', 'like', "%{$query}%")
                        ->orWhere('email', 'like', "%{$query}%")
                        ->orderBy('id', 'desc')
                        ->paginate(20);

        return view('admin.users', compact('users', 'query'));
    }

    public function stats()
    {
        // Estatísticas detalhadas
        $stats = [
            'total_accounts' => Account::count(),
            'total_users' => TbUser::count(),
            'accounts_with_email' => Account::whereNotNull('email')->where('email', '!=', '')->count(),
            'accounts_today' => Account::whereDate('created_at', today())->count(),
            'accounts_this_week' => Account::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'accounts_this_month' => Account::whereMonth('created_at', now()->month)->count(),
        ];

        // Gráfico de registros por dia (últimos 30 dias)
        $dailyStats = Account::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                            ->where('created_at', '>=', now()->subDays(30))
                            ->groupBy('date')
                            ->orderBy('date')
                            ->get();

        return view('admin.stats', compact('stats', 'dailyStats'));
    }
}
