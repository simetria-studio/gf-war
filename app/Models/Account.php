<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $connection = 'pgsql_ls';
    protected $table = 'accounts';

    protected $fillable = [
        'id',
        'username',
        'password',
        'realname',
        'worldserver',
        'state',
        'charpassword',
        'health_online_time',
        'health_offline_time',
        'last_save_health_time',
        'use_charpassword',
        'char_max_num',
        'win_os_bit',
        'email'
    ];

    protected $casts = [
        'use_charpassword' => 'boolean',
        'worldserver' => 'integer',
        'state' => 'integer',
        'health_online_time' => 'integer',
        'health_offline_time' => 'integer',
        'last_save_health_time' => 'integer',
        'char_max_num' => 'integer',
        'win_os_bit' => 'integer'
    ];

    public $timestamps = false;
}
