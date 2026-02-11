<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Actualite extends Model
{
    protected $fillable = [
        'categorie',
        'image',
        'titre',
        'libelle',
        'description',
        'est_dans_carrousel',
        'date_actualite'
    ];
    
    protected $casts = [
        'est_dans_carrousel' => 'boolean',
        'date_actualite' => 'date',
    ];
    
    protected $dates = [
        'date_actualite',
    ];
}
