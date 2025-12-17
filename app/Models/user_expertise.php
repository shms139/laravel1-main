<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class user_expertise extends Model
{
    use HasFactory;
    

    protected $fillable = [
        'user_id',
        'expertise_id',
    ];

    public function user()
    {
        return $this->belongsTo(user::class,$this->user_id);
    }


    public function Expertise()
    {
        return $this->belongsTo(Expertise::class,$this->expertise_id);
    }
}
