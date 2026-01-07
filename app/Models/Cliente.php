<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clienti';

    protected $fillable = [
        'nome', 'cognome', 'telefono', 'email', 'compleanno', 'punti_attuali', 'totale_speso'
    ];

    protected $casts = [
        'compleanno' => 'date',
    ];

    public function transazioni()
    {
        return $this->hasMany(Transazione::class);
    }

    // Metodo per calcolare se oggi è il compleanno
    public function haCompleannoOggi()
    {
        return $this->compleanno?->isBirthday(); // Laravel helper
    }

    // Metodo per quanti gruppi da 150 punti può redeemare
    public function quantiScontiDa150Punti()
    {
        return floor($this->punti_attuali / 150);
    }
}