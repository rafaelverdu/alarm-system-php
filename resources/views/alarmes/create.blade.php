<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Novo Alarme</h2>
    </x-slot>

    <div class="p-6 max-w-lg mx-auto bg-white rounded shadow-sm">
        <form method="POST" action="{{ route('alarmes.store') }}">
            @csrf

            <div class="mb-3">
                <label class="block mb-1 font-medium">Descrição</label>
                <input name="descricao" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-3">
                <label class="block mb-1 font-medium">Classificação</label>
                <select name="classificacao" class="w-full border rounded p-2">
                    <option value="Urgente">Urgente</option>
                    <option value="Emergente">Emergente</option>
                    <option value="Ordinario">Ordinário</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="block mb-1 font-medium">Equipamento</label>
                <select name="equipamento_id" class="w-full border rounded p-2">
                    @foreach($equipamentos as $equip)
                        <option value="{{ $equip->id }}">{{ $equip->nome }}</option>
                    @endforeach
                </select>
            </div>

            <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Salvar</button>
        </form>
    </div>
</x-app-layout>
