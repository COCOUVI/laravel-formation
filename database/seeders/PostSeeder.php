<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Post::create([
          "titre"=>"Naruto Shippuden ep1",
          "description"=>"Naissance de naruto a konoha",
          "user_id"=>1,
        ]);
    }
}
