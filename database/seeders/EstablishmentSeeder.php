<?php

namespace Database\Seeders;

use Faker\Factory as Faker;
use App\Models\Establishment;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class EstablishmentSeeder extends Seeder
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

        for($i = 0; $i < 5000; $i++){
            $data[] = [
                'hotel_name' => $faker->company(), 
                // 'age' => rand(16, 40),
                'status' => $faker->randomElement(['Accredited', 'Non-Accredited']),
            ];
        }

        $chunks = array_chunk($data, 5000);

        foreach($chunks as $chunk){
            Establishment::insert($chunk);
        }
    }
}
