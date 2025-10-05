@extends('layouts.app')

@section('title', 'Alarmes')

@section('content')
<div class="bg-white rounded-xl shadow p-6">
    <h2 class="text-2xl font-semibold mb-4">Cadastro de Alarmes</h2>

    <form method="POST" action="{{ route('alarmes.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        @csrf
        <input type="text" name="descricao" placeholder="Descrição do Alarme" class="border rounded p-2" required>
        <select name="classificacao" class="border rounded p-2" required>
            <option value="">Classificação</option>
            <option value="Urgente">Urgente</option>
            <option value="Emergente">Emergente</option>
            <option value="Ordinário">Ordinário</option>
        </select>
        <select name="equipamento_id" class="border rounded p-2" required>
            <option value="">Equipamento</option>
            @foreach ($equipamentos as $eq)
                <option value="{{ $eq->id }}">{{ $eq->nome }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 col-span-3">Salvar</button>
    </form>

    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="border-b">
                <th class="p-2">Descrição</th>
                <th class="p-2">Classificação</th>
                <th class="p-2">Equipamento</th>
                <th class="p-2">Status</th>
                <th class="p-2">Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($alarmes as $al)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-2">{{ $al->descricao }}</td>
                    <td class="p-2">{{ $al->classificacao }}</td>
                    <td class="p-2">{{ $al->equipamento->nome }}</td>
                    <td class="p-2">
                        <span class="px-2 py-1 rounded text-sm {{ $al->isAtivo() ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                            {{ $al->isAtivo() ? 'Ativo' : 'Inativo' }}
                        </span>
                    </td>
                    <td class="p-2">
                        <form action="{{ route('alarmes.ativar', $al) }}" method="POST" class="inline mr-2">
                            @csrf
                            <button type="submit" 
                                    class="px-3 py-1 rounded text-white {{ $al->isAtivo() ? 'bg-gray-400 cursor-not-allowed' : 'bg-green-600 hover:bg-green-700' }}"
                                    {{ $al->isAtivo() ? 'disabled' : '' }}>
                                Ativar
                            </button>
                        </form>
                        <form action="{{ route('alarmes.desativar', $al) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" 
                                    class="px-3 py-1 rounded text-white {{ !$al->isAtivo() ? 'bg-gray-400 cursor-not-allowed' : 'bg-red-600 hover:bg-red-700' }}"
                                    {{ !$al->isAtivo() ? 'disabled' : '' }}>
                                Desativar
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
