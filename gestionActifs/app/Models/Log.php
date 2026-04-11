<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

use App\Models\User;

class Log extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'message',
        'user',
        'table',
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

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
