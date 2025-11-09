<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'name' => 'Interactive Multimedia',
            'slug' => Str::slug('Interactive Multimedia'),
            'description' => 'Bidang yang mempelajari interkasi manusia dengan teknologi visual dan multimedia.'
        ]);

        Category::create([
            'name' => 'Software Engineering',
            'slug' => Str::slug('Software Engineering'),
            'description' => 'Bidang yang berfokus pada perancangan, pengembangan, dan pemeliharaan perangkat lunak.'
        ]);
    }
}
