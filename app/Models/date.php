<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class date extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'day',
        'start_hours_24',
        'minutes'
    ];

    public function Available_Appointment()
    {
        return $this->hasMany(Available_Appointment::class);
    }

    public function Reserving_Appointment()
    {
        return $this->hasMany(Reserving_Appointment::class);
    }



}
