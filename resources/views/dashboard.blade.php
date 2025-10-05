@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="bg-white rounded-xl shadow p-6">
    <h2 class="text-2xl font-semibold mb-4">Alarmes Atuados</h2>

    <form method="GET" class="mb-4">
        <input type="text" name="filtro" value="{{ request('filtro') }}" placeholder="Filtrar por descrição..." class="border rounded p-2 w-full md:w-1/3">
    </form>

    <table class="w-full text-left border-collapse mb-6">
        <thead>
            <tr class="border-b">
                <th class="p-2">Data Entrada</th>
                <th class="p-2">Data Saída</th>
                <th class="p-2">Status</th>
                <th class="p-2">Alarme</th>
                <th class="p-2">Equipamento</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($atuados as $a)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-2">{{ $a->data_entrada ? $a->data_entrada->format('d/m/Y H:i') : '-' }}</td>
                    <td class="p-2">{{ $a->data_saida ? $a->data_saida->format('d/m/Y H:i') : '-' }}</td>
                    <td class="p-2">
                        <span class="px-2 py-1 rounded text-sm {{ $a->status === 'Ativo' ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                            {{ $a->status ?? '-' }}
                        </span>
                    </td>
                    <td class="p-2">{{ $a->alarme->descricao ?? 'N/A' }}</td>
                    <td class="p-2">{{ $a->alarme->equipamento->nome ?? 'N/A' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3 class="text-xl font-semibold mb-2">Top 3 Alarmes Mais Atuados</h3>
    <ul>
        @foreach ($top3 as $t)
            <li>{{ $t->alarme->descricao ?? 'N/A' }} ({{ $t->total }} vezes)</li>
        @endforeach
    </ul>
</div>
@endsection
