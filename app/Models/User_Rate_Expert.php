<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User_Rate_Expert extends Model
{
    use HasFactory;
    protected $fillable = [
        'rate',
        'user_id',
        'expert_id'
    ];
 


    public function expert()
    {
        return $this->belongsTo(expert::class,$this->expert_id);
    }

    public function user()
    {
        return $this->belongsTo(User::class,$this->user_id);
    }


}
