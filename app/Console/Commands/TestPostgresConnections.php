<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TestPostgresConnections extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:postgres';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Testa as conexões PostgreSQL configuradas';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Testando conexões PostgreSQL...');
        $this->newLine();

        // Verificar extensões PHP
        $this->info('📋 Verificando extensões PHP:');
        $extensions = ['pgsql', 'pdo_pgsql'];

        foreach ($extensions as $ext) {
            if (extension_loaded($ext)) {
                $this->info("✅ {$ext} - Instalada");
            } else {
                $this->error("❌ {$ext} - NÃO INSTALADA");
            }
        }

        $this->newLine();

        // Testar conexões
        $connections = ['pgsql_gs', 'pgsql_ls', 'pgsql_ms'];

        foreach ($connections as $connection) {
            $this->info("🔗 Testando conexão: {$connection}");

            try {
                $pdo = DB::connection($connection)->getPdo();
                $this->info("✅ {$connection} - Conectada com sucesso!");

                // Testar uma query simples
                $result = DB::connection($connection)->select('SELECT version() as version');
                $version = $result[0]->version ?? 'Desconhecida';
                $this->info("   📊 Versão PostgreSQL: " . substr($version, 0, 50) . "...");

            } catch (\Exception $e) {
                $this->error("❌ {$connection} - Erro: " . $e->getMessage());
            }

            $this->newLine();
        }

        // Verificar tabelas
        $this->info('📊 Verificando tabelas:');

        try {
            // Verificar tabela accounts
            $accountsCount = DB::connection('pgsql_ls')->table('accounts')->count();
            $this->info("✅ Tabela 'accounts' (gf_ls) - {$accountsCount} registros");
        } catch (\Exception $e) {
            $this->error("❌ Tabela 'accounts' - Erro: " . $e->getMessage());
        }

        try {
            // Verificar tabela tb_user
            $tbUserCount = DB::connection('pgsql_ms')->table('tb_user')->count();
            $this->info("✅ Tabela 'tb_user' (gf_ms) - {$tbUserCount} registros");
        } catch (\Exception $e) {
            $this->error("❌ Tabela 'tb_user' - Erro: " . $e->getMessage());
        }

        $this->newLine();
        $this->info('🎯 Teste concluído!');
    }
}
