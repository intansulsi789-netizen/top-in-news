<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        // 🔥 Pastikan user admin ada
        $user = User::firstOrCreate(
            ['email' => 'admin@evolution.com'],
            [
                'name' => 'Evolution Admin',
                'password' => Hash::make('password'),
            ]
        );

        $categories = ['Technology', 'Business', 'Lifestyle', 'Sports', 'Health', 'Entertainment'];
        $types = ['News', 'Breaking', 'Analysis', 'Report', 'Tutorial', 'Review'];

        $faker = Faker::create('en_US');

        // ❌ HAPUS TRUNCATE (biar data tidak hilang lagi)
        // News::truncate();

        // ⭐ 1 NEWS UTAMA (FEATURED)
        News::create([
            'title' => 'The Future of Artificial Intelligence in 2026',
            'slug' => Str::slug('The Future of Artificial Intelligence in 2026'),
            'description' => 'AI continues to reshape industries with rapid innovation and global impact.',
            'content' => 'Artificial Intelligence is transforming industries like healthcare, education, transportation, and business at an unprecedented speed.',
            'image' => 'https://picsum.photos/seed/ai-feature/800/400',
            'category' => 'Technology',
            'type' => 'News',
            'is_live' => true,
            'is_trending' => true,
            'views' => 9999,
            'status' => 'published',
            'user_id' => $user->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 🔥 50 DUMMY NEWS
        for ($i = 0; $i < 50; $i++) {
            $title = $faker->catchPhrase();

            News::create([
                'title' => $title,
                'slug' => Str::slug($title . '-' . $i),
                'description' => $faker->realText(100),
                'content' => $faker->realText(500),
                'image' => 'https://picsum.photos/seed/news' . $i . '/800/400',
                'category' => $categories[array_rand($categories)],
                'type' => $types[array_rand($types)],
                'is_live' => $faker->boolean(15),
                'is_trending' => $faker->boolean(25),
                'views' => $faker->numberBetween(10, 10000),
                'status' => 'published',
                'user_id' => $user->id,
                'created_at' => $faker->dateTimeBetween('-1 month', 'now'),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('✅ Seeder berhasil: 51 News dibuat tanpa menghapus data lama!');
    }
}