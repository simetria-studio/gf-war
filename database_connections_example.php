<?php

/**
 * Exemplo de como usar as múltiplas conexões PostgreSQL configuradas
 *
 * Este arquivo demonstra como acessar os diferentes bancos de dados
 * configurados no Laravel.
 */

// Exemplo 1: Usando a conexão padrão (gf_gs)
use Illuminate\Support\Facades\DB;

// A conexão padrão já está configurada para gf_gs
$users = DB::table('users')->get();

// Exemplo 2: Usando conexões específicas
// Banco gf_gs
$gsData = DB::connection('pgsql_gs')->table('sua_tabela')->get();

// Banco gf_ls
$lsData = DB::connection('pgsql_ls')->table('sua_tabela')->get();

// Banco gf_ms
$msData = DB::connection('pgsql_ms')->table('sua_tabela')->get();

// Exemplo 3: Usando Models com conexões específicas
class GsModel extends Model
{
    protected $connection = 'pgsql_gs';
    protected $table = 'sua_tabela_gs';
}

class LsModel extends Model
{
    protected $connection = 'pgsql_ls';
    protected $table = 'sua_tabela_ls';
}

class MsModel extends Model
{
    protected $connection = 'pgsql_ms';
    protected $table = 'sua_tabela_ms';
}

// Exemplo 4: Testando as conexões
try {
    // Teste conexão gf_gs
    DB::connection('pgsql_gs')->getPdo();
    echo "Conexão gf_gs: OK\n";

    // Teste conexão gf_ls
    DB::connection('pgsql_ls')->getPdo();
    echo "Conexão gf_ls: OK\n";

    // Teste conexão gf_ms
    DB::connection('pgsql_ms')->getPdo();
    echo "Conexão gf_ms: OK\n";

} catch (Exception $e) {
    echo "Erro na conexão: " . $e->getMessage() . "\n";
}

// Exemplo 5: Configuração equivalente ao código PHP original fornecido
// Em vez de usar pg_connect(), agora você pode usar:

// Equivalente a: $db_gs = pg_connect("host=$server_host dbname=gf_gs user=$db_user password=$db_password");
$db_gs = DB::connection('pgsql_gs');

// Equivalente a: $db_ls = pg_connect("host=$server_host dbname=gf_ls user=$db_user password=$db_password");
$db_ls = DB::connection('pgsql_ls');

// Equivalente a: $db_ms = pg_connect("host=$server_host dbname=gf_ms user=$db_user password=$db_password");
$db_ms = DB::connection('pgsql_ms');

?>
