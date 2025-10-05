<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('equipamentos', function (Blueprint $table) {
        $table->id();
        $table->string('nome');
        $table->string('numero_serie')->unique();
        $table->enum('tipo', ['Tensao', 'Corrente', 'Oleo']);
        $table->timestamps(); // created_at = data de cadastro
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipamentos');
    }
};
