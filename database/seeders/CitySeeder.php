<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        City::insert([
            ['name'=>'Ludhiana'],
            ['name'=>'Jaipur'],
            ['name'=>'Surat'],
        ]);
    }
}
