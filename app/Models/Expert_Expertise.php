<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expert_Expertise extends Model
{
    use HasFactory;

    protected $fillable = [
        'expert_id',
        'expertise_id',
        'details'
    ];

    public function expert()
    {
        return $this->belongsTo(expert::class,$this->expert_id);
    }


    public function Expertise()
    {
        return $this->belongsTo(Expertise::class,$this->expertise_id);
    }
}
