<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expertise extends Model
{
    use HasFactory;


    protected $fillable = [
        'type'
    ];

    public function Expert()
    {
        return $this->hasMany(Expert_Expertise::class);
    }
}
