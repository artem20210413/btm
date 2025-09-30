<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductAttribute;

class ProductAttributeSeeder extends Seeder
{
    public function run(): void
    {
        $attrs = [
            ['code'=>'diameter','name'=>'Диаметр','type'=>'number'],
            ['code'=>'steel_mark','name'=>'Марка стали','type'=>'string'],
            ['code'=>'length_m','name'=>'Длина, м','type'=>'number'],
            ['code'=>'surface','name'=>'Поверхность','type'=>'string'],
            ['code'=>'supply_format','name'=>'Формат поставки','type'=>'string'],
        ];
        foreach ($attrs as $a) ProductAttribute::firstOrCreate(['code'=>$a['code']], $a);
    }
}
