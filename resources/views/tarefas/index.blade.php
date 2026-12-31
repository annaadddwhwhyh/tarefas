<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Minhas Tarefas</h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto px-4">
        @if (session('sucesso'))
            <p class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('sucesso') }}</p>
        @endif
        <a href="{{ route('tarefas.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">+ Nova tarefa</a>

        <p class="mt-6 text-gray-600">
            Ordenar por:
            <a href="{{ route('tarefas.index', ['ordenar' => 'data_fim', 'status' => $filtro]) }}" class="ml-2 {{ $ordenar == 'data_fim' ? 'font-bold text-indigo-600' : '' }}">Data</a>
            <a href="{{ route('tarefas.index', ['ordenar' => 'status', 'status' => $filtro]) }}" class="ml-2 {{ $ordenar == 'status' ? 'font-bold text-indigo-600' : '' }}">Status</a>
        </p>

        <p class="mt-2 text-gray-600">
            Mostrar:
            <a href="{{ route('tarefas.index', ['ordenar' => $ordenar]) }}" class="ml-2 {{ $filtro == null ? 'font-bold text-indigo-600' : '' }}">Todas</a>
            @foreach (['pendente' => 'Pendentes', 'em andamento' => 'Em andamento', 'concluída' => 'Concluídas'] as $valor => $texto)
                <a href="{{ route('tarefas.index', ['ordenar' => $ordenar, 'status' => $valor]) }}" class="ml-2 {{ $filtro == $valor ? 'font-bold text-indigo-600' : '' }}">{{ $texto }}</a>
            @endforeach
        </p>

        @if ($tarefas->isEmpty() && $filtro)
            <p class="mt-6 text-gray-600">Não há tarefas com este status.</p>
        @elseif ($tarefas->isEmpty())
            <p class="mt-6 text-gray-600">Ainda não tens tarefas. 🎉</p>
        @else
            <table class="w-full mt-6 bg-white rounded shadow">
                <thead>
                    <tr class="text-left border-b">
                        <th class="p-3">Título</th>
                        <th class="p-3">Data de fim</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tarefas as $tarefa)
                        <tr class="border-b">
                            <td class="p-3">{{ $tarefa->titulo }}</td>
                            <td class="p-3">{{ $tarefa->data_fim }}</td>
                            <td class="p-3"><x-etiqueta :status="$tarefa->status" /></td>
                            <td class="p-3">
                                <a href="{{ route('tarefas.edit', $tarefa->id) }}" class="text-indigo-600">Editar</a>
                            
                                <form action="{{ route('tarefas.destroy', $tarefa->id) }}" method="POST" class="inline ml-3" onsubmit="return confirm('Apagar esta tarefa?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600">Apagar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</x-app-layout>