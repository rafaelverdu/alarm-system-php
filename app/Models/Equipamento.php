<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipamento extends Model
{
    protected $fillable = ['nome', 'numero_serie', 'tipo'];

    public function alarmes()
    {
        return $this->hasMany(Alarme::class);
    }
}
