<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\project;
class projectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Project::insert([
['title'=>'Website A','image'
=> 'project1.png','category'=>
'website'],
['title'=>'App B','image'
=> 'project2.png','category'=>
'mobile_app'],
['title'=>'System C','image'
=> 'project3.png','category'=>
'System'],
['title'=>'Website D','image'
=> 'project4.png','category'=>
'website'],


            
        ]);
    }
}