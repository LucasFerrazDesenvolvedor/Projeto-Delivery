<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entregador extends Model
{
    protected $table = 'entregadores';

    protected $fillable = [
        'nome',
        'telefone',
        'veiculo',
        'ativo'
    ];

    // Um entregador pode ter vários pedidos
    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }
}
