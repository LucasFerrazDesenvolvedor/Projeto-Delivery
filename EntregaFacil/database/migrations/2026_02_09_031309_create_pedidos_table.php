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
        Schema::create('pedidos', function (Blueprint $table) {
    $table->id();

    $table->foreignId('cliente_id')
          ->constrained('clientes');
    
    $table->foreignId('entregador_id')
      ->nullable()
      ->constrained('entregadores')
      ->nullOnDelete();

    $table->decimal('total',10,2)->default(0);

    $table->enum('status',[
        'novo',
        'em_preparo',
        'saiu_entrega',
        'entregue',
        'cancelado'
    ])->default('novo');

    $table->string('forma_pagamento')->nullable();
    $table->text('observacoes')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
