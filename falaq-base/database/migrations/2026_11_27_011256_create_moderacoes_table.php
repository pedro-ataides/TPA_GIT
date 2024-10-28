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
        Schema::create('moderacoes', function (Blueprint $table) {
            $table->id();
            
            // 🎫 Ticket #013: Chave estrangeira e exclusão em cascata
            $table->foreignId('pergunta_id')->constrained()->cascadeOnDelete();
            
            // Colunas solicitadas
            $table->text('motivo');
            $table->string('status')->default('analisando');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('moderacoes');
    }
};