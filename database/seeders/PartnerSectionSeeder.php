<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PartnerSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PartnerSection::create([
            'heading' => 'Why Partner With',
            'highlight' => 'BoutiqueHub?',
            'subheading' => 'Join hundreds of boutiques already growing their business with us',
        ]);

    }
}
