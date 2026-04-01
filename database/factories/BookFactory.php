<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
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
           'Book_name' => $this -> faker -> word,
           'slug'=> $this -> faker -> slug,
           'Author_name' => $this -> faker -> name,
           'description' => $this -> faker -> paragraph,
           'detail' => $this -> faker -> paragraph,
           'price' => $this -> faker -> numberBetween(100-1000),
           'rating' => $this -> faker -> numberBetween(1-5),
        ];
    }
}
