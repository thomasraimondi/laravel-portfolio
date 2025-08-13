<?php

namespace Database\Seeders;

use App\Models\Technology;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TechnologySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $technologies = [
            [
                'name' => 'HTML',
                'color' => '#E34F26',
            ],
            [
                'name' => 'CSS',
                'color' => '#1572B6',
            ],
            [
                'name' => 'JavaScript',
                'color' => '#F7DF1E',
            ],
            [
                'name' => 'PHP',
                'color' => '#777BB4',
            ],
            [
                'name' => 'Laravel',
                'color' => '#FF2D20',
            ],
            [
                'name' => 'MySQL',
                'color' => '#4479A1',
            ],
            [
                'name' => 'PostgreSQL',
                'color' => '#336791',
            ],
            [
                'name' => 'Docker',
                'color' => '#2496ED',
            ],
            [
                'name' => 'Git',
                'color' => '#F05032',
            ],
            [
                'name' => 'GitHub',
                'color' => '#181717',
            ],
            [
                'name' => 'Vue.js',
                'color' => '#4FC08D',
            ],
            [
                'name' => 'React',
                'color' => '#61DAFB',
            ],
            [
                'name' => 'Node.js',
                'color' => '#339933',
            ],
            [
                'name' => 'Express',
                'color' => '#000000',
            ],
            [
                'name' => 'Tailwind',
                'color' => '#38BDF8',
            ],
            [
                'name' => 'Bootstrap',
                'color' => '#563D7C',
            ],
            [
                'name' => 'JWT',
                'color' => '#000000',
            ],
            [
                'name' => 'API',
                'color' => '#000000',
            ],
        ];
        foreach ($technologies as $technology) {
            Technology::create($technology);
        }
    }
}
