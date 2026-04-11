<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

use App\Models\Entretien;
use App\Models\Actif;

class EntretienActif extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'date_debut',
        'date_fin',
        'type',
        'tache',
        'prix',
        'id_actif',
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
          
public function getDateDebutAttribute($value)
{
    $date = \Carbon\Carbon::parse($value);
    return $date->format('d/m/Y');
}

public function getDateFinAttribute($value)
{
    $date = \Carbon\Carbon::parse($value);
    return $date->format('d/m/Y');
}

    
    //----------------------------------------------------------

    public function actif()
{
    return $this->belongsTo(Actif::class, 'id_actif');
}


}