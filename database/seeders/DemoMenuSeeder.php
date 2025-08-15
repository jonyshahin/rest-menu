<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Menu;
use App\Models\MenuSection;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DemoMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menu = Menu::firstOrCreate(['slug' => 'main'], ['name' => 'Main Menu', 'is_active' => true]);
        $sections = collect(['Sandwiches', 'Drinks', 'Desserts'])->map(function ($name) use ($menu) {
            return MenuSection::create(['menu_id' => $menu->id, 'name' => $name, 'sort' => 0, 'is_active' => true]);
        });

        // Items
        Item::factory(12)->create()->each(function ($item) use ($sections) {
            // variants
            $item->variants()->createMany([
                ['name' => 'Small', 'price_delta' => 0, 'is_default' => true, 'sort' => 0],
                ['name' => 'Medium', 'price_delta' => 1, 'sort' => 1],
                ['name' => 'Large', 'price_delta' => 2, 'sort' => 2],
            ]);

            // attach to random section with sort
            $sec = $sections->random();
            $sec->items()->attach($item->id, ['sort' => rand(0, 100)]);
        });
    }
}
