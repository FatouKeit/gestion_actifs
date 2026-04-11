<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Message;
use Carbon\Carbon;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'role',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    
 //--------------------------------------------------------------------------

    // MESSAGERIE
    public function messagesReceived()
    {
        return $this->hasMany(Message::class, 'destinataire_id');
    }

    public function messagesSent()
    {
        return $this->hasMany(Message::class, 'expediteur_id');
    }

//------------------------------------------------------------------------------

    // DROITS D'ACCES A LA GESTION DES UTILISATEURS (CREER? MODIFIER? SUPPRIMER, VOIR)
    public function isAdmin()
    {
        return $this->role === 'Admin';
    }
    
    public function isSuperAdmin()
    {
        return $this->role === 'SuperAdmin';
    }    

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
    
}
