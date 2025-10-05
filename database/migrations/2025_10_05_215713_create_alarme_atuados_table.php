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
    Schema::create('alarme_atuados', function (Blueprint $table) {
        $table->id();
        $table->foreignId('alarme_id')->constrained('alarmes')->onDelete('cascade');
        $table->timestamp('data_entrada')->nullable();
        $table->timestamp('data_saida')->nullable();
        $table->enum('status', ['Ativo', 'Inativo'])->default('Ativo');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alarme_atuados');
    }
};
