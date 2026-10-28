<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Moderacao extends Model
{
    use HasFactory;

    // 👇 Adicione esta linha para forçar o nome correto da tabela
    protected $table = 'moderacoes';

    // 🎫 Ticket #014: Array $fillable
    protected $fillable = ['pergunta_id', 'motivo', 'status'];

    // 🎫 Ticket #014: Relacionamento com Pergunta
    public function pergunta(): BelongsTo
    {
        return $this->belongsTo(Pergunta::class);
    }
}