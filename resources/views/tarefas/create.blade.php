<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Nova Tarefa</h2>
    </x-slot>

    <div class="py-8 max-w-xl mx-auto px-4">
        <form action="{{ route('tarefas.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
            @csrf

            <div>
                <label class="block font-medium">Título</label>
                <input type="text" name="titulo" value="{{ old('titulo') }}" class="w-full border rounded p-2">
                @error('titulo') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-medium">Descrição</label>
                <textarea name="descricao" class="w-full border rounded p-2">{{ old('descricao') }}</textarea>
            </div>

            <div>
                <label class="block font-medium">Data de fim</label>
                <input type="date" name="data_fim" value="{{ old('data_fim') }}" class="w-full border rounded p-2">
                @error('data_fim') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-medium">Status</label>
                <select name="status" class="w-full border rounded p-2">
                    <option value="pendente">Pendente</option>
                    <option value="em andamento">Em andamento</option>
                    <option value="concluída">Concluída</option>
                </select>
            </div>

            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Guardar</button>
            <a href="{{ route('tarefas.index') }}" class="ml-2 text-gray-600">Cancelar</a>
        </form>
    </div>
</x-app-layout>