<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alarme extends Model
{
    protected $fillable = ['descricao', 'classificacao', 'equipamento_id'];

    public function equipamento()
    {
        return $this->belongsTo(Equipamento::class);
    }

    public function atuacoes()
    {
        return $this->hasMany(AlarmeAtuado::class);
    }

    public function isAtivo()
    {
        return $this->atuacoes()->where('status', 'Ativo')->exists();
    }
}

