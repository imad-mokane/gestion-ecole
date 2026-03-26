<?php

namespace Database\Factories;
use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\School>
 */
class SchoolFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = School::class;
    public function definition(): array
    {
        return [
            //
            'name' => 'OFPPT  ' . $this->faker->city,
            'max' => $this->faker->numberBetween(500,2000),
        ];
    }
}
