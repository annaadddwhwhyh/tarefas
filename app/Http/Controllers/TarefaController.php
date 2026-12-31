<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarefa;

class TarefaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Só aceita 'status'; qualquer outra coisa ordena por data
        $ordenar = $request->input('ordenar') == 'status' ? 'status' : 'data_fim';

        // Só filtra se o status for um dos três; senão mostra todas
        $filtro = $request->input('status');
        if (! in_array($filtro, ['pendente', 'em andamento', 'concluída'])) {
            $filtro = null;
        }

        $consulta = Tarefa::where('user_id', auth()->id());

        if ($filtro) {
            $consulta->where('status', $filtro);
        }

        $tarefas = $consulta->orderBy($ordenar)->get();

        return view('tarefas.index', compact('tarefas', 'ordenar', 'filtro'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tarefas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'titulo' => 'required|max:255',
            'descricao' => 'nullable',
            'data_fim' => 'required|date',
            'status' => 'required|in:pendente,em andamento,concluída',
        ]);

        $dados['user_id'] = auth()->id();
        Tarefa::create($dados);

        return redirect()->route('tarefas.index')->with('sucesso', 'Tarefa criada!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tarefa = Tarefa::where('user_id', auth()->id())->findOrFail($id);
        return view('tarefas.edit', compact('tarefa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tarefa = Tarefa::where('user_id', auth()->id())->findOrFail($id);

        $dados = $request->validate([
            'titulo' => 'required|max:255',
            'descricao' => 'nullable',
            'data_fim' => 'required|date',
            'status' => 'required|in:pendente,em andamento,concluída',
        ]);

        $tarefa->update($dados);

        return redirect()->route('tarefas.index')->with('sucesso', 'Tarefa atualizada!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tarefa = Tarefa::where('user_id', auth()->id())->findOrFail($id);
        $tarefa->delete();

        return redirect()->route('tarefas.index')->with('sucesso', 'Tarefa apagada!');
    }
}
