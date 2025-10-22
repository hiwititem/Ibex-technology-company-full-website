<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
 use App\Models\Blog;
class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
  

public function run(): void
{
    Blog::create([
        'title' => 'Delicious Pizza',
        'description' => 'Veniam debitis quaerat officiis quasi cupiditate quo...',
        'image' => 'f1.png',
        'category' => 'technology',
    ]);
    // Add more...
}

}