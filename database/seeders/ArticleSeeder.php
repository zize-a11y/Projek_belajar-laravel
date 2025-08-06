<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        Article::factory()->count(5)->create()->each(function ($article) {
            $article->tags()->createMany([
                ['tag' => fake()->word()],
                ['tag' => fake()->word()],
                ['tag' => fake()->word()],
            ]);
        });
    }
}