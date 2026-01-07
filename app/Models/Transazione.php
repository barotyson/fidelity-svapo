<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transazione extends Model
{
    protected $table = 'transazioni';
    protected $fillable = ['cliente_id', 'importo', 'punti_guadagnati', 'tipo', 'note'];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}