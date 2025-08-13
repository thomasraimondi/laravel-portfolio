<?php

namespace Database\Seeders;

use App\Models\Type;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'name' => 'Web',
                'description' => 'Progetti web',
            ],
            [
                'name' => 'Mobile',
                'description' => 'Progetti mobile',
            ],
            [
                'name' => 'Desktop',
                'description' => 'Progetti desktop',
            ],
        ];
        foreach ($types as $type) {
            Type::create($type);
        }
    }
}
