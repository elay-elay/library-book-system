<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        return [
            'student_number' => fake()->unique()->numerify('##########'),
            'name' => fake()->name(),
            'course' => fake()->randomElement(['BS Computer Science', 'BS Information Technology', 'BS Engineering', 'BA Communication']),
            'year_section' => fake()->randomElement(['1-1', '2-2', '3-1', '4-2']),
            'email' => fake()->unique()->safeEmail(),
        ];
    }
}
