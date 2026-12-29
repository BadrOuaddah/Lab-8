<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $examples = [
            ['name' => 'Smartphone', 'description' => 'Téléphone intelligent', 'price' => 699.99, 'quantity' => 12, 'category' => 'Électronique'],
            ['name' => 'Roman', 'description' => 'Livre de lecture', 'price' => 14.99, 'quantity' => 30, 'category' => 'Livres'],
            ['name' => 'T-shirt', 'description' => 'T-shirt en coton', 'price' => 19.99, 'quantity' => 25, 'category' => 'Vêtements'],
        ];

        foreach ($examples as $item) {
            $category = Category::where('name', $item['category'])->firstOrFail();

            Product::firstOrCreate(
                ['name' => $item['name']],
                [
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'category_id' => $category->id,
                ]
            );
        }
    }
}
