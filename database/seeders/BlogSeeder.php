<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blog;
use App\Models\User;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        // Factory-generated blogs
        Blog::factory()->count(5)->create(['user_id' => $user->id]);

        // Manually created dummy blogs
        $staticBlogs = [
            [
                'title' => 'Laravel 12 Released!',
                'description' => 'Explore the new features and improvements in Laravel 12.',
                'image' => 'blogs/laravel12.jpg',
            ],
            [
                'title' => 'Getting Started with Sanctum',
                'description' => 'Sanctum provides a featherweight authentication system for SPAs.',
                'image' => 'blogs/sanctum-guide.jpg',
            ],
            [
                'title' => 'Top 10 PHP Tips for Clean Code',
                'description' => 'Writing clean PHP code is essential for maintainability.',
                'image' => 'blogs/php-tips.jpg',
            ],
        ];

        foreach ($staticBlogs as $blog) {
            Blog::create(array_merge($blog, ['user_id' => $user->id]));
        }
    }
}