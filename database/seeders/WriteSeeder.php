<?php

namespace Database\Seeders;

use App\Models\Writer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class WriteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

         for ($i = 0; $i < 3; $i++) {
            $specialization = $faker->randomElement(['Interactive Multimedia', 'Software Engineering']);

            Writer::create([
                'name' => $faker->name(),
                'photo' => 'profile.jpg',
                'bio' => 'Spesialis ' . $specialization,
            ]);
         }
    }
}
