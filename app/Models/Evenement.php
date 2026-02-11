<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evenement extends Model
{
    protected $fillable = [
        'type',
        'image',
        'titre',
        'libelle',
        'description',
        'archiver',
        'date_evenement',
        'lieu',
        'heure_debut',
        'heure_fin'
    ];
    
    protected $casts = [
        'archiver' => 'boolean',
        'date_evenement' => 'date',
        'heure_debut' => 'datetime:H:i',
        'heure_fin' => 'datetime:H:i',
    ];
    
    protected $dates = [
        'date_evenement',
        'heure_debut',
        'heure_fin',
    ];
    
    public function medias()
    {
        return $this->hasMany(Media::class);
    }

    public function getFormattedDateAttribute()
    {
        return $this->date_evenement->format('d/m/Y');
    }
    
    public function getFormattedStartTimeAttribute()
    {
        return $this->heure_debut->format('H:i');
    }
    
    public function getFormattedEndTimeAttribute()
    {
        return $this->heure_fin->format('H:i');
    }
}
