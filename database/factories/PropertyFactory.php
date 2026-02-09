<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

class PropertyFactory extends Factory
{
    protected $model = Property::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(4),
            'price' => $this->faker->numberBetween(100000, 1000000),
            'location' => $this->faker->address(),
            'bedrooms' => $this->faker->numberBetween(1, 6),
            'bathrooms' => $this->faker->numberBetween(1, 4),
            'square_feet' => $this->faker->numberBetween(500, 5000),
            'image_url' => $this->faker->imageUrl(800, 600, 'house', true, 'real-estate'),
        ];
    }
}
