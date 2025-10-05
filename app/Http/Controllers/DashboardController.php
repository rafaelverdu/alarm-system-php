<?php

namespace App\Http\Controllers;

use App\Models\AlarmeAtuado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = AlarmeAtuado::with('alarme.equipamento');

        if ($request->has('filtro') && $request->filtro) {
            $query->whereHas('alarme', function($q) use ($request) {
                $q->where('descricao', 'like', '%' . $request->filtro . '%');
            });
        }

        $atuados = $query->orderBy('data_entrada', 'desc')->get();

        $top3 = AlarmeAtuado::select('alarme_id', DB::raw('count(*) as total'))
            ->groupBy('alarme_id')
            ->orderByDesc('total')
            ->take(3)
            ->with('alarme')
            ->get();

        // Ensure we have empty collections if no data
        $atuados = $atuados ?? collect();
        $top3 = $top3 ?? collect();

        return view('dashboard', compact('atuados', 'top3'));
    }
}
