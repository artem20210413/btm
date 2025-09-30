<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{PostCategory, Post};

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $cat = PostCategory::firstOrCreate(['slug'=>'news'], ['name'=>'Новости']);
        Post::create([
            'post_category_id' => $cat->id,
            'slug' => 'cement-producer',
            'title' => 'Цемент от производителя',
            'excerpt' => 'Качество и соответствие стандартам EN.',
            'body' => 'Тестовая статья.',
            'reading_minutes' => 9,
            'published_at' => now(),
            'is_active' => true,
        ]);
    }
}
