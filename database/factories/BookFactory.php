<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    protected $model = Book::class;

    public function definition(): array
    {
        $quantity = fake()->numberBetween(1, 20);

        return [
            'title' => fake()->sentence(),
            'author' => fake()->name(),
            'isbn' => fake()->isbn13(),
            'quantity' => $quantity,
            'available_quantity' => fake()->numberBetween(1, $quantity),
        ];
    }
}
