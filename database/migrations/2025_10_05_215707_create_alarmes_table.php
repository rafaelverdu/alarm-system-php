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
    Schema::create('alarmes', function (Blueprint $table) {
        $table->id();
        $table->string('descricao');
        $table->enum('classificacao', ['Urgente', 'Emergente', 'Ordinario']);
        $table->foreignId('equipamento_id')->constrained('equipamentos')->onDelete('cascade');
        $table->timestamps(); // created_at = data de cadastro
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alarmes');
    }
};
