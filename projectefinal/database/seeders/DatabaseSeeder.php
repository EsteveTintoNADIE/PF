<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Pizza;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Categories reals
        $categories = [
            ['name' => 'Clàssiques'],
            ['name' => 'Carn'],
            ['name' => 'Vegetarianes'],
            ['name' => 'Especials'],
        ];

        foreach ($categories as $cat) {
            \App\Models\Category::create($cat);
        }

        // Pizzes reals
        $pizzas = [
            // CLÀSSIQUES (id = 1)
            ["name"=>"Margherita Classica","description"=>"Tomàquet San Marzano, mozzarella i alfàbrega fresca.","price"=>8.50,"category_id"=>1],
            ["name"=>"Napolitana","description"=>"Tomàquet, mozzarella, anxoves i olives.","price"=>9.00,"category_id"=>1],
            ["name"=>"Prosciutto","description"=>"Mozzarella, pernil dolç i orenga.","price"=>9.50,"category_id"=>1],
            ["name"=>"Funghi","description"=>"Xampinyons frescos, mozzarella i tomàquet.","price"=>9.20,"category_id"=>1],
            ["name"=>"Quattro Formaggi","description"=>"Mozzarella, gorgonzola, parmesà i formatge de cabra.","price"=>11.00,"category_id"=>1],

            // CARN (id = 2)
            ["name"=>"Diavola","description"=>"Salami picant, mozzarella i salsa de tomàquet.","price"=>10.50,"category_id"=>2],
            ["name"=>"BBQ Chicken","description"=>"Pollastre, salsa BBQ, mozzarella i ceba cruixent.","price"=>11.50,"category_id"=>2],
            ["name"=>"Pepperoni Power","description"=>"Doble pepperoni i formatge fos.","price"=>11.00,"category_id"=>2],
            ["name"=>"Carbonara Pizza","description"=>"Bacon, ou, crema i parmesà.","price"=>12.00,"category_id"=>2],
            ["name"=>"Meat Lovers","description"=>"Vedella, pollastre, bacon i pepperoni.","price"=>13.50,"category_id"=>2],

            // VEGETARIANES (id = 3)
            ["name"=>"Vegetariana Felice","description"=>"Pebrot, carbassó, xampinyons i olives.","price"=>9.50,"category_id"=>3],
            ["name"=>"Spinaci","description"=>"Espinacs, mozzarella i ricotta.","price"=>9.80,"category_id"=>3],
            ["name"=>"Mediterrània","description"=>"Tomàquet sec, olives negres i feta.","price"=>10.20,"category_id"=>3],
            ["name"=>"Pesto Verde","description"=>"Salsa pesto, tomàquets cherry i mozzarella.","price"=>10.00,"category_id"=>3],
            ["name"=>"Veggie Deluxe","description"=>"Verdures a la planxa i formatge de cabra.","price"=>11.00,"category_id"=>3],

            // ESPECIALS (id = 4)
            ["name"=>"La Mia Mama","description"=>"La recepta secreta de la casa amb carn, formatge i ceba.","price"=>12.50,"category_id"=>4],
            ["name"=>"Truffata","description"=>"Crema de tòfona, mozzarella i parmesà.","price"=>13.00,"category_id"=>4],
            ["name"=>"Hawaiana Italiana","description"=>"Pinya, pernil dolç i mozzarella.","price"=>11.50,"category_id"=>4],
            ["name"=>"Pizza del Xef","description"=>"Ingredients sorpresa segons el dia.","price"=>12.00,"category_id"=>4],
            ["name"=>"Inferno","description"=>"Xoriço picant, bitxo i formatge extra.","price"=>12.00,"category_id"=>4],
        ];

        foreach ($pizzas as $pizza) {
            \App\Models\Pizza::create($pizza);
        }

        // La resta sí que pot ser random
        \App\Models\User::factory(10)->create();
        \App\Models\Order::factory(15)->create();
        \App\Models\OrderItem::factory(30)->create();
        \App\Models\Review::factory(40)->create();
    }

}
