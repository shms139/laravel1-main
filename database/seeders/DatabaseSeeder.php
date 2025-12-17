<?php

namespace Database\Seeders;

use App\Models\Expertise;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            DateSeeder::class,
            ExpertiseSeeder::class
        ]);
        // \App\Models\User::factory(10)->create();
    }
}
