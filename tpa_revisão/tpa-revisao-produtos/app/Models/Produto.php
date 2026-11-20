<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'categoria',
        'garantia_meses',
        'preco',
        'estoque',
        'vendedor_id',
    ];

    protected function casts(): array
    {
        return [
            'preco' => 'decimal:2',
            'garantia_meses' => 'integer',
            'estoque' => 'integer',
        ];
    }

    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vendedor_id');
    }
    
        public function vendas()
    {
        return $this->belongsToMany(Venda::class)->withPivot('quantidade', 'preco_unitario');
    }
}