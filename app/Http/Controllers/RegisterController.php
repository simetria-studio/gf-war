<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Account;
use App\Models\TbUser;
use Carbon\Carbon;

class RegisterController extends Controller
{
    public function show()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $message = '';

        $request->validate([
            'username' => 'required|string|max:255',
            'password' => 'required|string|min:1',
            'realname' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255'
        ]);

        $username = $request->input('username');
        $password = $request->input('password');
        $realname = $request->input('realname', $username); // Usa username se não informado
        $email = $request->input('email', '');

        if (!empty($username) && !empty($password)) {
            // Verificar se o usuário já existe
            $existingAccount = Account::where('username', $username)->first();

            if ($existingAccount) {
                $message = "<font color='red'>USERNAME '$username' ALREADY REGISTERED</font>";
            } else {
                try {
                    DB::beginTransaction();

                    // Obter próximo ID disponível
                    $nextId = $this->getNextAvailableId();

                    // Hash da senha (MD5 como no código original)
                    $pwdMd5 = md5($password);

                    // Criar conta no banco gf_ls (accounts)
                    $account = Account::create([
                        'id' => $nextId,
                        'username' => $username,
                        'password' => $pwdMd5,
                        'realname' => $realname,
                        'worldserver' => 0,
                        'state' => 0,
                        'charpassword' => '',
                        'health_online_time' => 0,
                        'health_offline_time' => 0,
                        'last_save_health_time' => 0,
                        'use_charpassword' => false,
                        'char_max_num' => 6,
                        'win_os_bit' => 0,
                        'email' => $email
                    ]);

                    if (!$account) {
                        throw new \Exception('Failed to create account');
                    }

                    // Criar usuário no banco gf_ms (tb_user)
                    $tbUser = TbUser::create([
                        'mid' => $username,
                        'password' => $pwdMd5,
                        'pwd' => $pwdMd5,
                        'idnum' => $nextId,
                        'byauthority' => 0,
                        'pvalues' => 10,
                        'expiredate' => null,
                        'billingrule' => 0,
                        'status' => 0,
                        'regdate' => Carbon::now(),
                        'lastlogindate' => null,
                        'memberid' => '',
                        'clientip' => $request->ip(),
                        'updatetime' => Carbon::now(),
                        'bonus' => 0
                    ]);

                    if (!$tbUser) {
                        throw new \Exception('Failed to create tb_user');
                    }

                    DB::commit();
                    $message = "<font color='green'>ACCOUNT '$username' CREATED</font>";

                } catch (\Exception $e) {
                    DB::rollback();
                    $message = "<font color='red'>ACCOUNT CREATION ERROR: " . $e->getMessage() . "</font>";
                }
            }
        } else {
            $message = "<font color='red'>USERNAME AND PASSWORD ARE REQUIRED</font>";
        }

        return view('register', compact('message'));
    }

    private function getNextAvailableId()
    {
        // Obter o próximo ID disponível
        $maxId = Account::max('id') ?? 0;
        $nextId = $maxId + 1;

        // Verificar se o ID já existe e encontrar o próximo disponível
        while (Account::where('id', $nextId)->exists()) {
            $nextId++;
        }

        return $nextId;
    }

    public function status()
    {
        return view('status');
    }

    public function gold()
    {
        return view('gold');
    }

    public function characters()
    {
        return view('characters');
    }

    public function gm()
    {
        return view('gm');
    }

    public function change()
    {
        return view('change');
    }
}
