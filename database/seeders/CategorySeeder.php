<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $root = Category::create(['slug'=>'metal','name'=>'Металлопрокат','position'=>1]);
        Category::create(['slug'=>'cement','name'=>'Цемент','position'=>2]);
        Category::create(['slug'=>'concrete','name'=>'Бетон','position'=>3]);
        Category::create(['slug'=>'structures','name'=>'Металлоконструкции','position'=>4]);
        Category::create(['slug'=>'transport','name'=>'Транспорт','position'=>5]);

        // Children
        foreach (['Арматура','Труба профильная','Труба круглая','Швеллер','Двутавр','Лист','Уголок','Квадрат','Полоса','Катанка','Сетка','Проволока'] as $i => $name) {
            Category::create(['parent_id'=>$root->id,'slug'=>str('metal-'.($i+1))->slug(), 'name'=>$name, 'position'=>$i+1]);
        }
    }
}
