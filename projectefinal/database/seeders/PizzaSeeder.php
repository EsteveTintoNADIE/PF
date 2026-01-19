<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pizza;

class PizzaSeeder extends Seeder
{
    public function run(): void
    {
        $pizzas = [
            [
                "name" => "Margherita Classica",
                "description" => "Tomàquet San Marzano, mozzarella fresca i alfàbrega.",
                "price" => 8.50,
                "category_id" => 1
            ],
            [
                "name" => "Diavola Piccante",
                "description" => "Tomàquet, mozzarella, salami picant i oli de bitxo.",
                "price" => 10.00,
                "category_id" => 1
            ],
            [
                "name" => "Quattro Formaggi",
                "description" => "Mozzarella, gorgonzola, parmesà i formatge de cabra.",
                "price" => 11.00,
                "category_id" => 1
            ],
            [
                "name" => "La Mia Mama",
                "description" => "La recepta secreta de la casa: carn, formatge, ceba i amor italià.",
                "price" => 12.50,
                "category_id" => 1
            ],
            [
                "name" => "BBQ Chicken",
                "description" => "Pollastre, salsa BBQ, mozzarella i ceba cruixent.",
                "price" => 11.50,
                "category_id" => 1
            ],
            [
                "name" => "Vegetariana Felice",
                "description" => "Tomàquet, mozzarella, pebrot, xampinyons, olives i carbassó.",
                "price" => 9.50,
                "category_id" => 1
            ],
        ];

        foreach ($pizzas as $pizza) {
            Pizza::create($pizza);
        }
    }
}
