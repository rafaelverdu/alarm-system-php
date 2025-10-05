@extends('layouts.app')

@section('title', 'Equipamentos')

@section('content')
<div class="bg-white rounded-xl shadow p-6">
    <h2 class="text-2xl font-semibold mb-4">Cadastro de Equipamentos</h2>

    <form method="POST" action="{{ route('equipamentos.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        @csrf
        <input type="text" name="nome" placeholder="Nome" class="border rounded p-2" required>
        <input type="text" name="numero_serie" placeholder="Número de Série" class="border rounded p-2" required>
        <select name="tipo" class="border rounded p-2" required>
            <option value="">Tipo</option>
            <option value="Tensao">Tensão</option>
            <option value="Corrente">Corrente</option>
            <option value="Oleo">Óleo</option>
        </select>
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 col-span-2">Salvar</button>
    </form>

    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="border-b">
                <th class="p-2">Nome</th>
                <th class="p-2">Número de Série</th>
                <th class="p-2">Tipo</th>
                <th class="p-2">Data</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($equipamentos as $eq)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-2">{{ $eq->nome }}</td>
                    <td class="p-2">{{ $eq->numero_serie }}</td>
                    <td class="p-2">{{ $eq->tipo }}</td>
                    <td class="p-2">{{ $eq->created_at->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
