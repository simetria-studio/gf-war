<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('gold_sales', function (Blueprint $table) {
            $table->id();
            $table->integer('character_id'); // ID do personagem que está vendendo
            $table->string('character_name'); // Nome do personagem
            $table->integer('account_id'); // ID da conta do vendedor
            $table->string('account_name'); // Nome da conta do vendedor
            $table->bigInteger('gold_amount'); // Quantidade de gold em copper
            $table->decimal('price_per_gold', 10, 2); // Preço por unidade de gold
            $table->decimal('total_price', 10, 2); // Preço total
            $table->string('currency', 10)->default('BRL'); // Moeda (BRL, USD, etc)
            $table->enum('status', ['pending', 'active', 'sold', 'cancelled'])->default('pending');
            $table->bigInteger('gold_verified')->nullable(); // Gold verificado no banco
            $table->timestamp('sync_attempted_at')->nullable(); // Última tentativa de sincronização
            $table->text('description')->nullable(); // Descrição opcional
            $table->integer('buyer_account_id')->nullable(); // ID da conta compradora
            $table->string('buyer_account_name')->nullable(); // Nome da conta compradora
            $table->timestamp('sold_at')->nullable(); // Data da venda
            $table->timestamps();

            // Índices
            $table->index(['character_id', 'status']);
            $table->index(['account_id', 'status']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gold_sales');
    }
};
