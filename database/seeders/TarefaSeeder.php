<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TarefaSeeder extends Seeder
{
    public function run(): void
    {
        // Utilizador de exemplo (só é criado se ainda não existir)
        $user = User::firstOrCreate(
            ['email' => 'teste@tarefas.test'],
            ['name' => 'Utilizador Teste', 'password' => Hash::make('password')]
        );

        // Administrador de exemplo
        $admin = User::firstOrCreate(
            ['email' => 'admin@tarefas.test'],
            ['name' => 'Administrador', 'password' => Hash::make('password')]
        );
        $admin->is_admin = true;
        $admin->save();

        $tarefas = [
            ['titulo' => 'Comprar pão', 'descricao' => 'Passar na padaria de manhã', 'data_fim' => '2027-01-05', 'status' => 'pendente'],
            ['titulo' => 'Marcar dentista', 'descricao' => 'Ligar para a clínica', 'data_fim' => '2027-01-15', 'status' => 'pendente'],
            ['titulo' => 'Arrumar o quarto', 'descricao' => null, 'data_fim' => '2026-12-20', 'status' => 'concluída'],
            ['titulo' => 'Ler um livro', 'descricao' => 'Ler 20 páginas por dia', 'data_fim' => '2027-01-12', 'status' => 'em andamento'],
        ];

        foreach ($tarefas as $tarefa) {
            $user->tarefas()->firstOrCreate(['titulo' => $tarefa['titulo']], $tarefa);
        }
    }
}
