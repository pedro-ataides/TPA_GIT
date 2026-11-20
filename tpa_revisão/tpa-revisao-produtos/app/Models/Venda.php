<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venda extends Model
{
    use HasFactory;

    protected $fillable = ['cliente_id'];

    // Relacionamento: Uma venda pertence a um cliente (User)
    public function cliente()
    {
        return $this->belongsTo(User::class, 'cliente_id');
    }

    // Relacionamento: Uma venda tem vários produtos (com quantidade e preço salvos na pivô)
    public function produtos()
    {
        return $this->belongsToMany(Produto::class)
                    ->withPivot('quantidade', 'preco_unitario')
                    ->withTimestamps();
    }
}