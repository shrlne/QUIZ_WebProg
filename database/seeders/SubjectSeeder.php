<?php

namespace Database\Seeders;

use App\Models\Subject;
use App\Models\Category;
use App\Models\Writer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $imId = Category::where('slug', 'interactive-multimedia')->value('id');
        $seId = Category::where('slug', 'software-engineering')->value('id');
        $writerIds = Writer::pluck('id')->all();

        $subjects = [
            // Interactive Multimedia
            ['category_id' => $imId, 'title' => 'Human and Computer Interaction', 'image_path' => 'humanComputerInteraction.jpg'],
            ['category_id' => $imId, 'title' => 'User Experience', 'image_path' => 'userExperience.jpg'],
            ['category_id' => $imId, 'title' => 'User Experience for Digital Immersive Technology', 'image_path' => 'userExperience2.jpg'],
            // Software Engineering
            ['category_id' => $seId, 'title' => 'Pattern Software Design', 'image_path' => 'psd.jpg'],
            ['category_id' => $seId, 'title' => 'Agile Software Development', 'image_path' => 'agile.jpg'],
            ['category_id' => $seId, 'title' => 'Code Reengineering', 'image_path' => 'code.jpg'],
        ];

        foreach ($subjects as $s) {
            $imagePath = $s['image_path'] ?? $faker->imageUrl(800, 400, 'education', true);
            Subject::create([
                'category_id' => $s['category_id'],
                'writer_id'   => $faker->randomElement($writerIds),
                'title'       => $s['title'],
                'slug'        => Str::slug($s['title']),
                'image_path'  => $imagePath,
                'description' => 'Materi ini membahas ' . $s['title'] . ' secara ringkas dan aplikatif untuk mahasiswa.',
                'content'     => 'Pada topik ' . $s['title'] . ', mahasiswa akan mempelajari konsep dasar, studi kasus, dan praktik penerapan di dunia nyata. ' . $faker->paragraphs(5, true),
            ]);
        }
    }
}
