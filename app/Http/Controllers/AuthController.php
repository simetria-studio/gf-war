<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Account;
use App\Models\TbUser;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ]);

        $username = $request->input('username');
        $password = $request->input('password');
        $pwdMd5 = md5($password);

        // Buscar usuário na tabela tb_user (onde está a senha)
        // Verificar tanto senha MD5 quanto senha em texto simples
        $tbUser = TbUser::where('mid', $username)
                       ->where(function($query) use ($pwdMd5, $password) {
                           $query->where('password', $pwdMd5)
                                 ->orWhere('password', $password);
                       })
                       ->first();

        if ($tbUser) {
            // Buscar dados da conta na tabela accounts
            $account = Account::where('id', $tbUser->idnum)->first();

            if ($account) {
                // Login bem-sucedido
                session([
                    'user_id' => $account->id,
                    'username' => $account->username,
                    'realname' => $account->realname,
                    'email' => $account->email,
                    'logged_in' => true
                ]);

                // Atualizar último login no tb_user
                $tbUser->lastlogindate = now();
                $tbUser->clientip = $request->ip();
                $tbUser->save();

                return redirect()->route('user.dashboard')->with('success', 'Login realizado com sucesso!');
            } else {
                return redirect()->back()->with('error', 'Conta não encontrada na tabela accounts!');
            }
        } else {
            return redirect()->back()->with('error', 'Username ou senha incorretos!');
        }
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login')->with('success', 'Logout realizado com sucesso!');
    }

    public function profile()
    {
        if (!session('logged_in')) {
            return redirect()->route('login');
        }

        $account = Account::find(session('user_id'));
        $tbUser = TbUser::where('idnum', session('user_id'))->first();

        return view('auth.profile', compact('account', 'tbUser'));
    }

    public function updateProfile(Request $request)
    {
        if (!session('logged_in')) {
            return redirect()->route('login');
        }

        $request->validate([
            'realname' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'current_password' => 'required|string',
            'new_password' => 'nullable|string|min:1'
        ]);

        $account = Account::find(session('user_id'));
        $tbUser = TbUser::where('idnum', session('user_id'))->first();

        // Verificar senha atual na tabela tb_user
        $currentPassword = $request->input('current_password');
        $currentPasswordMd5 = md5($currentPassword);

        if (!$tbUser || ($tbUser->password !== $currentPasswordMd5 && $tbUser->password !== $currentPassword)) {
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

            return redirect()->route('auth.profile')->with('success', 'Perfil atualizado com sucesso!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Erro ao atualizar perfil: ' . $e->getMessage());
        }
    }
}
