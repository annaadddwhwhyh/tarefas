<?php

namespace App\Http\Controllers;

use App\Models\Tarefa;

class AdminController extends Controller
{
    public function index()
    {
        // O admin vê as tarefas de todos os utilizadores
        $tarefas = Tarefa::with('user')->orderBy('data_fim')->get();

        return view('admin.index', compact('tarefas'));
    }
}
