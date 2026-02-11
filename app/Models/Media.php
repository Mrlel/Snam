<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $fillable = ['titre', 'type', 'date'];
    
    public function images()
    {
        return $this->hasMany(MediaImage::class)->orderBy('ordre');
    }
}
