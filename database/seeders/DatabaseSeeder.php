<?php

namespace Database\Seeders;

use App\Models\NewsArticle;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@mitrasyariahbank.local'],
            [
                'name' => 'Admin Bank Mitra Syariah',
                'password' => Hash::make('MitraSyariah2026!'),
            ]
        );

        foreach (config('site.news', []) as $item) {
            NewsArticle::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'date_label' => $item['date'],
                    'image' => $item['image'],
                    'excerpt' => $item['excerpt'],
                    'body' => implode("\n\n", $item['paragraphs']),
                    'is_published' => true,
                ]
            );
        }
    }
}
