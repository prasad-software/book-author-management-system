<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create 5 authors with 3 books each
        Author::factory(5)
            ->has(Book::factory()->count(3))
            ->create();
    }
}
