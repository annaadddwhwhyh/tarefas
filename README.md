# Gestão de Tarefas

Aplicação web em Laravel para gerir tarefas (To-Do List).

Trabalho de avaliação de Desenvolvimento Web Back-End, CTeSP DWM, IPCB.
Ana Lourenço, n.º 20251167

## Funcionalidades

- Registo e login de utilizadores (Laravel Breeze)
- Criar, listar, editar e apagar tarefas
- Cada tarefa tem título, descrição, data de fim e status (pendente, em andamento, concluída)
- Ordenar a lista por data ou por status
- Filtrar a lista por status, com etiquetas de cores
- Validação dos formulários
- Cada utilizador vê apenas as suas tarefas
- O administrador vê as tarefas de todos os utilizadores

## Requisitos

- PHP 8.3 ou superior
- Composer
- Node.js e npm

## Instalação

1. Descarregar o projeto e entrar na pasta:

```
git clone https://github.com/annaadddwhwhyh/tarefas.git
cd tarefas
```

2. Instalar as dependências:

```
composer install
npm install
```

3. Criar o ficheiro `.env` e a chave da aplicação:

```
copy .env.example .env
php artisan key:generate
```

Em Mac ou Linux, usar `cp` em vez de `copy`.

4. Criar a base de dados (SQLite) com os dados de exemplo:

```
php artisan migrate --seed --force
```

5. Compilar o CSS e iniciar o servidor:

```
npm run build
php artisan serve
```

6. Abrir http://localhost:8000

## Contas de exemplo

| Tipo | Email | Password |
|---|---|---|
| Utilizador | teste@tarefas.test | password |
| Administrador | admin@tarefas.test | password |

## Onde está cada coisa

| Parte | Ficheiros |
|---|---|
| Models | `app/Models/Tarefa.php`, `app/Models/User.php` |
| Controllers | `app/Http/Controllers/TarefaController.php`, `AdminController.php` |
| Middleware | `app/Http/Middleware/AdminMiddleware.php` |
| Views | `resources/views/tarefas`, `resources/views/admin` |
| Rotas | `routes/web.php` |
| Migrations e seeders | `database/migrations`, `database/seeders` |
