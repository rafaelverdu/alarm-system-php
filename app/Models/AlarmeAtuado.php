<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlarmeAtuado extends Model
{
    protected $fillable = ['alarme_id', 'data_entrada', 'data_saida', 'status'];

    protected $casts = [
        'data_entrada' => 'datetime',
        'data_saida' => 'datetime',
    ];

    public function alarme()
    {
        return $this->belongsTo(Alarme::class);
    }
}
