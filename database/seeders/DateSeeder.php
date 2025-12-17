<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\date;

class DateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $days=["Saturday" , "Sunday",  "Monday", "Tuesday", "Wednesday", "Thursday",  "Friday"];
        for ($j=0; $j<7; $j++)
        {
            for ($i=0; $i<18; $i++)
            {
                $minutes = 0;
                if ($i%2!=0) $minutes=30;
                date::create([ 
                    'day'=>$days[$j],
                    'start_hours_24'=> 12+(int)($i/2),
                    'minutes'=> $minutes
                ]);
            }
        }
       
    }
}
