<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PedidoMaximo extends Model
{
  

    protected $fillable = [
    'zona_id',
    'minimo',
    'maximo',
    ];

    protected $casts = [
        'minimo' => 'integer',
        'maximo' => 'integer',
    ];

  
    public function zona()
    {
        return $this->belongsTo(Zona::class);
    }
}