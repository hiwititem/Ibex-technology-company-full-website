<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Portfolio;

class PortfolioSeeder extends Seeder
{

    public function run()
{
    Portfolio::create([
        'title' => 'Website Project 1',
        'image' => 'portfolio/photo_1.jpg',
        'category' => 'website',
        'link' => '#',
    ]);

    Portfolio::create([
        'title' => 'Mobile App Project 1',
        'image' => 'portfolio/photo_2.jpg',
        'category' => 'app',
        'link' => '#',
    ]);
}
    /**
    


 * Run the database seeds.
     */
    
}