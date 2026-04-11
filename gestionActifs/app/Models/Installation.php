<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

use App\Models\Actif;
use App\Models\Local;

class Installation extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'date_instale',
        'date_desinstale',
        'id_actif',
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

            // CHANGER FORMAT DATE
public function getDateInstaleAttribute($value)
{
    $date = \Carbon\Carbon::parse($value);
    return $date->format('d/m/Y');
}

// CHANGER FORMAT DATE
public function getDateDesinstaleAttribute($value)
{
    $date = \Carbon\Carbon::parse($value);
    return $date->format('d/m/Y');
}

    
    //----------------------------------------------------------

    //une affectation
    public function actif()
    {
        return $this->belongsTo(Actif::class, 'id_actif');
    }

    //une affectation se fait dans un seul local
    public function local()
{
    return $this->belongsTo(Local::class, 'id_local');
}
}

