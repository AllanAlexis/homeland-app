<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'product_code'    => strtoupper($this->faker->bothify('PROD#####')),
            'name'            => $this->faker->words(3, true),
            'quantity'        => $this->faker->numberBetween(1, 100),
            'price'           => $this->faker->randomFloat(2, 1, 1000),
            'entry_date'      => $this->faker->dateTimeBetween('-1 year', 'now'),
            'expiration_date' => $this->faker->dateTimeBetween('now', '+2 years'),
        ];
    }
}
