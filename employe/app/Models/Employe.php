<?php

namespace App\Models;

use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

use App\Models\Local;
use App\Models\Affectation;
use App\Models\Message;

class Employe extends Model implements AuthenticatableContract
{
    use Authenticatable;
    
    protected $fillable = [
        'id',
        'nom',
        'prenom',
        'email',
        'tel',
        'adresse',
        'password',
        'id_local',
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

    #Un employe se trouve dans un seul local
    public function local()
    {
        return $this->belongsTo(Local::class, 'id_local');
    }



    // MESSAGERIE
     //  MESSAGERIE
     public function messagesReceived()
     {
         return $this->hasMany(Message::class, 'destinataire_id');
     }
 
     public function messagesSent()
     {
         return $this->hasMany(Message::class, 'expediteur_id');
     }

     public function employe()
{
    return $this->belongsTo(Employe::class);
}

}
