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
        $categories = [
            'Electronics > Phones > Android',
            'Electronics > Phones > iOS',
            'Home & Kitchen > Appliances > Coffee Makers',
            'Sports & Outdoors > Fitness > Yoga',
            'Fashion > Women > Dresses',
            'Fashion > Men > Shirts',
            'Beauty > Skin Care > Moisturizers',
            'Toys & Games > Puzzles',
            'Automotive > Accessories > Car Care',
            'Books > Fiction > Fantasy',
        ];

        $colors = [
            'Red',
            'Blue',
            'Green',
            'Black',
            'White',
            'Yellow',
            'Pink',
            'Brown',
            'Gray',
            'Purple',
        ];
        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
        $fits = ['Regular', 'Slim', 'Relaxed', 'Skinny', 'Oversized'];
        $materials = ['Cotton', 'Polyester', 'Leather', 'Denim', 'Wool', 'Silk', 'Nylon'];
        $occasions = ['Casual', 'Formal', 'Sport', 'Party', 'Work', 'Outdoor'];

        return [
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->sentence(12, true),
            'price' => $this->faker->randomFloat(2, 5, 999),
            'category_path' => $this->faker->randomElement($categories),
            'brand' => $this->faker->company(),
            'color' => $this->faker->randomElement($colors),
            'size' => $this->faker->randomElement($sizes),
            'fit' => $this->faker->randomElement($fits),
            'material' => $this->faker->randomElement($materials),
            'occasion' => $this->faker->randomElement($occasions),
            'image_url' => $this->faker->imageUrl(600, 600, 'product', true),
        ];
    }
}
