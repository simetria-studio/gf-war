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
        Schema::create('character_sales', function (Blueprint $table) {
            $table->id();
            $table->integer('character_id'); // ID do personagem
            $table->string('character_name'); // Nome do personagem
            $table->integer('account_id'); // ID da conta do vendedor
            $table->string('account_name'); // Nome da conta do vendedor
            $table->integer('level')->default(1); // Nível do personagem (snapshot)
            $table->integer('class_id')->nullable(); // Classe (snapshot)
            $table->decimal('price', 12, 2); // Preço total da venda
            $table->string('currency', 10)->default('BRL'); // Moeda
            $table->enum('status', ['pending', 'active', 'sold', 'cancelled'])->default('active');
            $table->text('description')->nullable();
            $table->integer('buyer_account_id')->nullable();
            $table->string('buyer_account_name')->nullable();
            $table->timestamp('sold_at')->nullable();
            $table->timestamp('sync_attempted_at')->nullable();
            $table->timestamps();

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
        Schema::dropIfExists('character_sales');
    }
};


