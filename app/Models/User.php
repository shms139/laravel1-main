<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use App\Models\expert as expert;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
  

    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_photo',
        'description',
        'phone_number',
        'addresse',
        'wallet',
        'expert_id',
        'language',
        'wallet_id'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    public function expert()
    {
        return $this->belongsTo(expert::class);
    }

    public function Reserving_Appointment()
    {
        return $this->hasMany(Reserving_Appointment::class);
    }

    public function Favourite()
    {
        return $this->hasMany(Favourite::class);
    }

    public function User_Rate_Expert()
    {
        return $this->hasMany(User_Rate_Expert::class);
    }
}

