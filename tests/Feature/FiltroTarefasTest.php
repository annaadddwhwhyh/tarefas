<?php

use App\Models\Tarefa;
use App\Models\User;

beforeEach(function () {
    $this->ana = User::factory()->create();
    $this->outro = User::factory()->create();

    foreach (['pendente' => 'Estudar', 'em andamento' => 'Programar', 'concluída' => 'Descansar'] as $status => $titulo) {
        Tarefa::create(['user_id' => $this->ana->id, 'titulo' => $titulo, 'data_fim' => '2027-01-15', 'status' => $status]);
    }

    Tarefa::create(['user_id' => $this->outro->id, 'titulo' => 'Segredo', 'data_fim' => '2027-01-15', 'status' => 'pendente']);
});

test('sem filtro mostra todas as minhas tarefas', function () {
    $this->actingAs($this->ana)->get('/tarefas')
        ->assertOk()->assertSee('Estudar')->assertSee('Programar')->assertSee('Descansar')->assertDontSee('Segredo');
});

test('cada filtro mostra só as tarefas desse status', function (string $status, string $sim, array $nao) {
    $this->actingAs($this->ana)->get(route('tarefas.index', ['status' => $status, 'ordenar' => 'status']))
        ->assertOk()->assertSee($sim)->assertDontSee($nao)->assertDontSee('Segredo');
})->with([
    ['pendente', 'Estudar', ['Programar', 'Descansar']],
    ['em andamento', 'Programar', ['Estudar', 'Descansar']],
    ['concluída', 'Descansar', ['Estudar', 'Programar']],
]);

test('um status inventado mostra todas', function () {
    $this->actingAs($this->ana)->get('/tarefas?status=abc')
        ->assertOk()->assertSee('Estudar')->assertSee('Descansar');
    $this->actingAs($this->ana)->get('/tarefas?status[]=pendente')->assertOk();
});

test('filtro sem resultados mostra uma mensagem', function () {
    Tarefa::where('status', 'concluída')->delete();

    $this->actingAs($this->ana)->get(route('tarefas.index', ['status' => 'concluída']))
        ->assertOk()->assertSee('Não há tarefas com este status.');
});
