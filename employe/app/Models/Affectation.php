<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

use App\Models\Actif;
use App\Models\Employe;
use App\Models\Affectation;

class Affectation extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'date_retour',
        'id_actif',
        'id_employe',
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

        // CHANGER FORMAT DATE
public function getDateRetourAttribute($value)
{
    $date = \Carbon\Carbon::parse($value);
    return $date->format('d/m/Y');
}

        
        //--------------------------------------------------

    //une affectation
    public function actif()
    {
        return $this->belongsTo(Actif::class, 'id_actif');
    }

    //une affectation appartient à un employé
    public function employe()
{
    return $this->belongsTo(Employe::class, 'id_employe');
}


}


