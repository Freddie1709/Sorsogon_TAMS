<?php

namespace Database\Seeders;

use App\Models\Tourist;
use Faker\Factory as Faker;

use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TouristSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();

        $data = [];

        for($i = 0; $i < 10000; $i++){
            $data[] = [
                'name' => $faker->name(), 
                // 'age' => rand(16, 40),
                'type' => $faker->randomElement(['Domestic', 'Foreign']),
                'country' => $faker->country(),
                'continent' => $faker->randomElement(['Philippines', 'ASEAN', 'East Asia', 'South Asia', 'Middle East', 'North America', 'South America', 'Western Europe', 'Northern Europe', 'Southern Europe', 'Eastern Europe', 'Australia/Pacific', 'Africa', 'Others and Unspecified']),
                'created' =>  $faker->dateTimeBetween($startDate = '-2 years', $endDate = 'now', $timezone = null),
                'municipality' =>  $faker->randomElement(['Barcelona', 'Bulan', 'Bulusan', 'Casiguran', 'Castilla', 'Donsol', 'Gubat', 'Irosin', 'Juban', 'Magallanes', 'Matnog', 'Pilar', 'Prieto Diaz', 'Santa Magdalena', 'Sorsogon City']),
                'age' =>  $faker->randomElement(['0-10', '11-17', '18-30', '31-45', '45-59', '60 and above']),
                // 'hotel' => $faker->randomElement([1, 2]),

            ];
        }

        $chunks = array_chunk($data, 5000);

        foreach($chunks as $chunk){
            Tourist::insert($chunk);
        }
    }
}
