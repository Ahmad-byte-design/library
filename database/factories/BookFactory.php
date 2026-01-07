<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ISBN' => $this->faker->unique()->isbn13(),
            'title' => $this->faker->sentence(3),
            'price' => $this->faker->randomFloat(2, 5, 100),
            'mortgage' => $this->faker->randomFloat(2, 1, 50),
            'authorship_date' => $this->faker->date(),
            'category_id' =>Category::inRandomOrder()->first()->id,
            'cover' => null,
        ];
    }
}
