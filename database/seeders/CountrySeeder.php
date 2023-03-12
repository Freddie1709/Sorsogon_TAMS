<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Philippines
        DB::table('countries')->insert([
            'country' => 'Philippines',
            'continent' => 'Philippines'
        ]);

        // ASEAN
        DB::table('countries')->insert([
            'country' => 'Brunei',
            'continent' => 'ASEAN'
        ]);
        DB::table('countries')->insert([
            'country' => 'Cambodia',
            'continent' => 'ASEAN'
        ]);
        DB::table('countries')->insert([
            'country' => 'Indonesia',
            'continent' => 'ASEAN'
        ]);
        DB::table('countries')->insert([
            'country' => 'Laos',
            'continent' => 'ASEAN'
        ]);
        DB::table('countries')->insert([
            'country' => 'Malaysia',
            'continent' => 'ASEAN'
        ]);
        DB::table('countries')->insert([
            'country' => 'Myanmar',
            'continent' => 'ASEAN'
        ]);
        DB::table('countries')->insert([
            'country' => 'Singapore',
            'continent' => 'ASEAN'
        ]);
        DB::table('countries')->insert([
            'country' => 'Thailand',
            'continent' => 'ASEAN'
        ]);
        DB::table('countries')->insert([
            'country' => 'Vietnam',
            'continent' => 'ASEAN'
        ]);

        // East Asia
        DB::table('countries')->insert([
            'country' => 'China',
            'continent' => 'East Asia'
        ]);
        DB::table('countries')->insert([
            'country' => 'HongKong',
            'continent' => 'East Asia'
        ]);
        DB::table('countries')->insert([
            'country' => 'Japan',
            'continent' => 'East Asia'
        ]);
        DB::table('countries')->insert([
            'country' => 'Korea',
            'continent' => 'East Asia'
        ]);
        DB::table('countries')->insert([
            'country' => 'Taiwan',
            'continent' => 'East Asia'
        ]);

        // South Asia
        DB::table('countries')->insert([
            'country' => 'Bangladesh',
            'continent' => 'South Asia'
        ]);
        DB::table('countries')->insert([
            'country' => 'India',
            'continent' => 'South Asia'
        ]);
        DB::table('countries')->insert([
            'country' => 'Iran',
            'continent' => 'South Asia'
        ]);
        DB::table('countries')->insert([
            'country' => 'Nepal',
            'continent' => 'South Asia'
        ]);
        DB::table('countries')->insert([
            'country' => 'Pakistan',
            'continent' => 'South Asia'
        ]);
        DB::table('countries')->insert([
            'country' => 'Sri Lanka',
            'continent' => 'South Asia'
        ]);

        // Middle East
        DB::table('countries')->insert([
            'country' => 'Bahrain',
            'continent' => 'Middle East'
        ]);
        DB::table('countries')->insert([
            'country' => 'Egypt',
            'continent' => 'Middle East'
        ]);
        DB::table('countries')->insert([
            'country' => 'Israel',
            'continent' => 'Middle East'
        ]);
        DB::table('countries')->insert([
            'country' => 'Jordan',
            'continent' => 'Middle East'
        ]);
        DB::table('countries')->insert([
            'country' => 'Kuwait',
            'continent' => 'Middle East'
        ]);
        DB::table('countries')->insert([
            'country' => 'Saudi Arabia',
            'continent' => 'Middle East'
        ]);
        DB::table('countries')->insert([
            'country' => 'United Arab Imerates',
            'continent' => 'Middle East'
        ]);

        // North America
        DB::table('countries')->insert([
            'country' => 'Canada',
            'continent' => 'North America'
        ]);
        DB::table('countries')->insert([
            'country' => 'Mexico',
            'continent' => 'North America'
        ]);
        DB::table('countries')->insert([
            'country' => 'USA',
            'continent' => 'North America'
        ]);

        // South America
        DB::table('countries')->insert([
            'country' => 'Argentina',
            'continent' => 'South America'
        ]);
        DB::table('countries')->insert([
            'country' => 'Brazil',
            'continent' => 'South America'
        ]);
        DB::table('countries')->insert([
            'country' => 'Columbia',
            'continent' => 'South America'
        ]);
        DB::table('countries')->insert([
            'country' => 'Peru',
            'continent' => 'South America'
        ]);
        DB::table('countries')->insert([
            'country' => 'Venezuela',
            'continent' => 'South America'
        ]);

        // Western Europe
        DB::table('countries')->insert([
            'country' => 'Austria',
            'continent' => 'Western Europe'
        ]);
        DB::table('countries')->insert([
            'country' => 'Belgium',
            'continent' => 'Western Europe'
        ]);
        DB::table('countries')->insert([
            'country' => 'France',
            'continent' => 'Western Europe'
        ]);
        DB::table('countries')->insert([
            'country' => 'Germany',
            'continent' => 'Western Europe'
        ]);
        DB::table('countries')->insert([
            'country' => 'Luxemberg',
            'continent' => 'Western Europe'
        ]);
        DB::table('countries')->insert([
            'country' => 'Netherlands',
            'continent' => 'Western Europe'
        ]);
        DB::table('countries')->insert([
            'country' => 'Switzerland',
            'continent' => 'Western Europe'
        ]);

        // Northern Europe
        DB::table('countries')->insert([
            'country' => 'Denmark',
            'continent' => 'Northern Europe'
        ]);
        DB::table('countries')->insert([
            'country' => 'Finland',
            'continent' => 'Northern Europe'
        ]);
        DB::table('countries')->insert([
            'country' => 'Ireland',
            'continent' => 'Northern Europe'
        ]);
        DB::table('countries')->insert([
            'country' => 'Norway',
            'continent' => 'Northern Europe'
        ]);
        DB::table('countries')->insert([
            'country' => 'Sweden',
            'continent' => 'Northern Europe'
        ]);
        DB::table('countries')->insert([
            'country' => 'United Kingdom',
            'continent' => 'Northern Europe'
        ]);

        // Southern Europe
        DB::table('countries')->insert([
            'country' => 'Greece',
            'continent' => 'Southern Europe'
        ]);
        DB::table('countries')->insert([
            'country' => 'Italy',
            'continent' => 'Southern Europe'
        ]);
        DB::table('countries')->insert([
            'country' => 'Portugal',
            'continent' => 'Southern Europe'
        ]);
        DB::table('countries')->insert([
            'country' => 'Spain',
            'continent' => 'Southern Europe'
        ]);
        DB::table('countries')->insert([
            'country' => 'Union of Serbia and Montenegro',
            'continent' => 'Southern Europe'
        ]);

        // Eastern Europe
        DB::table('countries')->insert([
            'country' => 'Commonwealth of Independent States',
            'continent' => 'Eastern Europe'
        ]);
        DB::table('countries')->insert([
            'country' => 'Poland',
            'continent' => 'Eastern Europe'
        ]);
        DB::table('countries')->insert([
            'country' => 'Russia',
            'continent' => 'Eastern Europe'
        ]);

        // Australia/Pacific
        DB::table('countries')->insert([
            'country' => 'Guam',
            'continent' => 'Australia/Pacific'
        ]);
        DB::table('countries')->insert([
            'country' => 'Nauru',
            'continent' => 'Australia/Pacific'
        ]);
        DB::table('countries')->insert([
            'country' => 'New Zealand',
            'continent' => 'Australia/Pacific'
        ]);
        DB::table('countries')->insert([
            'country' => 'Papua New Guinea',
            'continent' => 'Australia/Pacific'
        ]);

        // Africa
        DB::table('countries')->insert([
            'country' => 'Nigeria',
            'continent' => 'Africa'
        ]);
        DB::table('countries')->insert([
            'country' => 'South Africa',
            'continent' => 'Africa'
        ]);

        // Others and Unspecified
        DB::table('countries')->insert([
            'country' => 'Others and Unspecified',
            'continent' => 'Others and Unspecified'
        ]);

    }
}
