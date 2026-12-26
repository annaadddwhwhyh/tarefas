<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarefa extends Model
{
    protected $fillable = ['user_id', 'titulo', 'descricao', 'data_fim', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
