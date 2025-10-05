<?php

namespace App\Http\Controllers;

use App\Models\Alarme;
use App\Models\Equipamento;
use App\Models\AlarmeAtuado;
use Illuminate\Http\Request;

class AlarmeController extends Controller
{
    public function index()
    {
        $alarmes = Alarme::with('equipamento')->get();
        $equipamentos = Equipamento::all();
        return view('alarmes.index', compact('alarmes', 'equipamentos'));
    }

    public function create()
    {
        $equipamentos = Equipamento::all();
        return view('alarmes.create', compact('equipamentos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'descricao' => 'required',
            'classificacao' => 'required',
            'equipamento_id' => 'required'
        ]);

        Alarme::create($validated);
        return redirect()->route('alarmes.index')->with('success', 'Alarme criado!');
    }

    public function ativar(Alarme $alarme)
    {
        AlarmeAtuado::create([
            'alarme_id' => $alarme->id,
            'data_entrada' => now(),
            'status' => 'Ativo'
        ]);
        return back();
    }

    public function desativar(Alarme $alarme)
    {
        $atuacao = $alarme->atuacoes()->where('status', 'Ativo')->latest()->first();
        if ($atuacao) {
            $atuacao->update([
                'data_saida' => now(),
                'status' => 'Inativo'
            ]);
        }
        return back();
    }
}
