<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Novo Equipamento</h2>
    </x-slot>

    <div class="p-6 max-w-lg mx-auto bg-white rounded shadow-sm">
        <form method="POST" action="{{ route('equipamentos.store') }}">
            @csrf

            <div class="mb-3">
                <label class="block mb-1 font-medium">Nome</label>
                <input name="nome" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-3">
                <label class="block mb-1 font-medium">Número de Série</label>
                <input name="numero_serie" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-3">
                <label class="block mb-1 font-medium">Tipo</label>
                <select name="tipo" class="w-full border rounded p-2">
                    <option value="Tensao">Tensão</option>
                    <option value="Corrente">Corrente</option>
                    <option value="Oleo">Óleo</option>
                </select>
            </div>

            <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Salvar</button>
        </form>
    </div>
</x-app-layout>
