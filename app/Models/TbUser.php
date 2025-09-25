<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TbUser extends Model
{
    protected $connection = 'pgsql_ms';
    protected $table = 'tb_user';

    // Definir a chave primária correta
    protected $primaryKey = 'idnum';
    public $incrementing = false; // idnum não é auto-incrementável

    protected $fillable = [
        'mid',
        'password',
        'pwd',
        'idnum',
        'byauthority',
        'pvalues',
        'expiredate',
        'billingrule',
        'status',
        'regdate',
        'lastlogindate',
        'memberid',
        'clientip',
        'updatetime',
        'bonus'
    ];

    protected $casts = [
        'idnum' => 'integer',
        'byauthority' => 'integer',
        'pvalues' => 'integer',
        'billingrule' => 'integer',
        'status' => 'integer',
        'bonus' => 'integer',
        'expiredate' => 'datetime',
        'regdate' => 'datetime',
        'lastlogindate' => 'datetime',
        'updatetime' => 'datetime'
    ];

    public $timestamps = false;
}
