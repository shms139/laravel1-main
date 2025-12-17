<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use app\Models\User;

class expert extends Model
{
    use HasFactory;
    protected $fillable = [
        'rate',
        'rate_counter',
        'pay',
        'user_id'
    ];

    public function user()
    {
        return $this->hasOne(User::class);
    }

   

    public function Expertise()
    {
        return $this->hasMany(Expert_Expertise::class);
    }


    public function Available_Appointment()
    {
        return $this->hasMany(Available_Appointment::class);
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