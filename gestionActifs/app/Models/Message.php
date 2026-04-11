<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

use App\Models\Employe;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'contenu',
        'lu',
        'expediteur_id',
        'destinataire_id',
        'created_at',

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

    public function expediteur()
{
    return $this->belongsTo(Employe::class, 'expediteur_id');
}

}
