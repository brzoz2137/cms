<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Page;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    Page::create([
        'slug' => 'home',
        'title' => 'Witaj na naszej stronie!',
        'content' => 'To jest treść edytowana z panelu admina.'
    ]);
    }
}
