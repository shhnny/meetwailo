<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Work and Career', '#F97316'],
            ['Education', '#0F766E'],
            ['Deliveries', '#65A30D'],
            ['Documents', '#BE185D'],
            ['Personal', '#8B5CF6'],
            ['Others', '#6B7280'],
        ];

        foreach ($categories as [$name, $color]) {
            Category::updateOrCreate(['name' => $name], ['color' => $color]);
        }
    }
}
