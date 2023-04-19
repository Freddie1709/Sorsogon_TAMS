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
                'address' => $faker->address(), 
                'province' => "Sorsogon", 
                'est_date' => "2023", 
                // 'desc' => "<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>", 
                // 'age' => rand(16, 40),
                'status' => $faker->randomElement(['Accredited', 'Non-Accredited']),
                'municipality' =>  $faker->randomElement(['Barcelona', 'Bulan', 'Bulusan', 'Casiguran', 'Castilla', 'Donsol', 'Gubat', 'Irosin', 'Juban', 'Magallanes', 'Matnog', 'Pilar', 'Prieto Diaz', 'Santa Magdalena', 'Sorsogon City']),
            ];
        }

        $chunks = array_chunk($data, 5000);

        foreach($chunks as $chunk){
            Establishment::insert($chunk);
        }
    }
}
