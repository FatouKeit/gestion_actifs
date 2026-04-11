<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

use App\Models\Actif;
use App\Models\Employe;

class Local extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'libelle',
        'description',
        'type',
        'etat',
        'disponibilite',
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
        
        //--------------------------------------------------

    #Un local contient un ou plusieurs actifs
    public function actifs()
    {
        return $this->hasMany(Actif::class, 'id_local');
    }

    #Un local habrite un ou plusieurs employé
    public function employes()
    {
        return $this->hasMany(Employe::class, 'id_local');
    }
}
