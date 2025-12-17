<?php

namespace Database\Seeders;

use App\Models\Expertise;
use Illuminate\Database\Seeder;

class ExpertiseSeeder extends Seeder
{

    public function run()
    {
        $expertises = [
            'Medical Consulting',
            'Professional Consulting',
            'Psychological Consulting',
            'Family Consulting',
            'Business and management Consulting',
        ];
        foreach ($expertises as $item) {
            Expertise::create([
                'type' => $item
            ]);
        }
    }
}