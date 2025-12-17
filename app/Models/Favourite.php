<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favourite extends Model
{
    protected $guarded = [];




    public function expert()
    {
        return $this->belongsTo(expert::class, $this->expert_id);
    }

    public function user()
    {
        return $this->belongsTo(User::class, $this->user_id);
    }
}
