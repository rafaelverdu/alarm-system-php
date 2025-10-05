<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Editar Equipamento</h2>
    </x-slot>

    <div class="p-6 max-w-lg mx-auto bg-white rounded shadow-sm">
        <form method="POST" action="{{ route('equipamentos.update', $equipamento) }}">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="block mb-1 font-medium">Nome</label>
                <input name="nome" value="{{ $equipamento->nome }}" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-3">
                <label class="block mb-1 font-medium">Número de Série</label>
                <input name="numero_serie" value="{{ $equipamento->numero_serie }}" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-3">
                <label class="block mb-1 font-medium">Tipo</label>
                <select name="tipo" class="w-full border rounded p-2">
                    <option value="Tensao" {{ $equipamento->tipo === 'Tensao' ? 'selected' : '' }}>Tensão</option>
                    <option value="Corrente" {{ $equipamento->tipo === 'Corrente' ? 'selected' : '' }}>Corrente</option>
                    <option value="Oleo" {{ $equipamento->tipo === 'Oleo' ? 'selected' : '' }}>Óleo</option>
                </select>
            </div>

            <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Salvar</button>
        </form>
    </div>
</x-app-layout>
