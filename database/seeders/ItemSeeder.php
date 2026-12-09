<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook', 'price' => 3.50, 'stock' => 100],
            ['name' => 'Pen',      'price' => 1.25, 'stock' => 250],
            ['name' => 'Stapler',  'price' => 7.00, 'stock' => 40],
            ['name' => 'Folder',   'price' => 0.99, 'stock' => 300],
            ['name' => 'Marker',   'price' => 2.10, 'stock' => 150],
            ['name' => 'Ruler',    'price' => 1.50, 'stock' => 80],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}