<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

use App\Models\Fournisseur;
use App\Models\Categorie;
use App\Models\Local;
use App\Models\Employe;
use App\Models\Log;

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

    protected $primaryKey = 'id';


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


    #Un actif concerne une seule categorie
    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'id_categorie');
    }


    public function affectation()
{
    return $this->hasOne(Affectation::class, 'id_actif');
}

public function logs()
{
    return $this->hasMany(Log::class, 'table', 'actifs');
}

}