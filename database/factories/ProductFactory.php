<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['Adidas Sneakers', 'Nike T-Shirt', 'Harry Potter Book', 'IKEA Sofa', 'Lego Set', 'Sony Headphones', 'Canon Camera', 'Rolex Watch', 'North Face Backpack', 'Adidas Shoes', 'Apple iPhone', 'Samsung Tablet', 'PlayStation 5', 'LG TV', 'Bose Speaker', 'Fitbit Fitness Tracker', 'Ray-Ban Sunglasses', 'GoPro Camera', 'Yeti Cooler', 'KitchenAid Mixer', 'Dyson Vacuum']),
            'description' => $this->faker->sentence(),
            'price' => $this->faker->randomFloat(2, 1, 100),
            'stock' => $this->faker->numberBetween(0, 100),
            'category' => $this->faker->randomElement(['Electronics', 'Clothing', 'Books', 'Home', 'Toys', 'Gadgets', 'Accessories', 'Outdoor', 'Fitness', 'Beauty', 'Health', 'Automotive', 'Music', 'Office', 'Pet Supplies']),
        ];
    }
}
