<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class FixDatabaseIssues extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:database-issues';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Corrige problemas de configuração de banco de dados';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔧 Corrigindo problemas de configuração de banco...');
        $this->newLine();

        // 1. Limpar todos os caches
        $this->info('🧹 Limpando caches...');
        try {
            $this->call('config:clear');
            $this->info('✅ Cache de configuração limpo');
        } catch (\Exception $e) {
            $this->warn('⚠️ Erro ao limpar cache de configuração: ' . $e->getMessage());
        }

        // 2. Limpar cache de aplicação manualmente
        $this->info('🗑️ Limpando cache de aplicação...');
        $cachePath = storage_path('framework/cache');
        if (File::exists($cachePath)) {
            File::deleteDirectory($cachePath);
            File::makeDirectory($cachePath, 0755, true);
            $this->info('✅ Cache de aplicação limpo');
        }

        // 3. Limpar cache de sessões
        $this->info('🔐 Limpando cache de sessões...');
        $sessionPath = storage_path('framework/sessions');
        if (File::exists($sessionPath)) {
            $files = File::files($sessionPath);
            foreach ($files as $file) {
                File::delete($file);
            }
            $this->info('✅ Cache de sessões limpo');
        }

        // 4. Verificar configurações
        $this->info('⚙️ Verificando configurações...');

        // Verificar configuração de sessão
        $sessionDriver = config('session.driver');
        if ($sessionDriver === 'file') {
            $this->info('✅ Sessões configuradas para usar arquivo');
        } else {
            $this->warn("⚠️ Sessões usando driver: {$sessionDriver}");
        }

        // Verificar configuração de cache
        $cacheStore = config('cache.default');
        if ($cacheStore === 'file') {
            $this->info('✅ Cache configurado para usar arquivo');
        } else {
            $this->warn("⚠️ Cache usando store: {$cacheStore}");
        }

        // 5. Gerar chave da aplicação se não existir
        $this->info('🔑 Verificando chave da aplicação...');
        $appKey = config('app.key');
        if (empty($appKey)) {
            $this->call('key:generate');
            $this->info('✅ Chave da aplicação gerada');
        } else {
            $this->info('✅ Chave da aplicação já existe');
        }

        $this->newLine();
        $this->info('🎯 Correções aplicadas!');
        $this->info('💡 Agora você pode testar o sistema de registro');
        $this->info('🌐 Acesse: http://localhost/register');
    }
}
