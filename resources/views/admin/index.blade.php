<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Administração: todas as tarefas</h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto px-4">
        <table class="w-full bg-white rounded shadow">
            <thead>
                <tr class="text-left border-b">
                    <th class="p-3">Utilizador</th>
                    <th class="p-3">Título</th>
                    <th class="p-3">Data de fim</th>
                    <th class="p-3">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tarefas as $tarefa)
                    <tr class="border-b">
                        <td class="p-3">{{ $tarefa->user->name }}</td>
                        <td class="p-3">{{ $tarefa->titulo }}</td>
                        <td class="p-3">{{ $tarefa->data_fim }}</td>
                        <td class="p-3"><x-etiqueta :status="$tarefa->status" /></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
