<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

use App\Models\Categorie;
use App\Models\Local;
use App\Models\Affectation;
use App\Models\EntretienActif;

class Actif extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'libelle',
        'fabricant',
        'modele',
        'qte',
        'prix',
        'etat',
        'fournisseur',
        'id_categorie',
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

    protected $primaryKey = 'id';

    #Un actif concerne une seule categorie
    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'id_categorie');
    }


    public function affectation()
{
    return $this->hasOne(Affectation::class, 'id_actif');
}


public function entretiens()
{
    return $this->hasMany(EntretienActif::class, 'id_actif');
}

}