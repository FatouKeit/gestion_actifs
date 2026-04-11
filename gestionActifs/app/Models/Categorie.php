<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

use App\Models\Actif;

class Categorie extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'libelle',
        'description',
        'created_at'
    ];

            // CHANGER FORMAT DATE
            public function getCreatedAtAttribute($value)
            {
                $date = \Carbon\Carbon::parse($value);
                return $date->format('d/m/Y H:i:s');
            }
            
            public function getUpdatedAtAttribute($value)
            {
                $date = \Carbon\Carbon::parse($value);
                return $date->format('d/m/Y H:i:s');
            }
    
    //----------------------------------------------------------

    #Une categorie concerne un ou plusieurs actifs
    public function actifs()
    {
        return $this->hasMany(Actif::class, 'id_categorie');
    }
}
