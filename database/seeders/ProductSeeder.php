<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Product, Category, ProductAttribute};

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $cat = Category::where('slug','metal-1')->first(); // Арматура
        if (!$cat) return;

        $p = Product::create([
            'category_id' => $cat->id,
            'sku' => 'ARM-55-6',
            'slug' => 'armatura-5-5-l6',
            'name' => 'Арматура 5.5 мм L 6 м',
            'unit' => 'п.м',
            'price_mdl' => 12.32,
            'weight_kg_per_m' => 0.222,
        ]);

        $map = [
            'diameter' => 5.5,
            'steel_mark' => 'A400C',
            'length_m' => 6,
            'surface' => 'Рифлёная',
            'supply_format' => 'В прутках',
        ];

        $sync = [];
        foreach ($map as $code => $val) {
            $attr = ProductAttribute::where('code',$code)->first();
            if ($attr) {
                $sync[$attr->id] = [
                    'value_string' => is_numeric($val) ? null : (string)$val,
                    'value_numeric' => is_numeric($val) ? (float)$val : null,
                ];
            }
        }
        $p->attributes()->sync($sync);
    }
}
