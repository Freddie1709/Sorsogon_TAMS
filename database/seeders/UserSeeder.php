<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'name' => 'System Admin',
            'email' => 'sample.admin@gmail.com',
            'password' => bcrypt('password'),
            // 'contact_no' => $request->contact_no,
            // 'position' => $data['position'],
            // 'municipality' => $request->municipality,
        ])->attachRole('1');
    }
}
