<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserving_Appointment extends Model
{
    use HasFactory;


    protected $fillable = [
        'date_id',
        'expert_id',
        'user_id'
    ];


    public function expert()
    {
        return $this->belongsTo(expert::class,$this->expert_id);
    }

    public function date()
    {
        return $this->belongsTo(date::class,$this->date_id);
    }
    public function user()
    {
        return $this->belongsTo(User::class,$this->user_id);
    }

   
}
