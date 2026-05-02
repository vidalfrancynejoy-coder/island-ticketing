<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BoatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('boats')->insert([
    ['name' => 'Evershine 1', 'capacity' => 40],
    ['name' => 'Evershine 2', 'capacity' => 250],
    ['name' => 'Indoraptor 2', 'capacity' => 40],
]);
    }
}
