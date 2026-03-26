<?php

namespace Database\Factories;
use App\Models\Sector;
use App\Models\School;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
        protected $model = Student::class;
    public function definition(): array
    {
        return [
            //
            'firstname' =>$this->faker->firstname,
            'lastname' =>$this->faker->lastname,
            'age' =>$this->faker->numberBetween(18, 30),
            'school_id'=> School::inRandomOrder()->first()->id,
            'sector_id'=> Sector::inRandomOrder()->first()->id,
            'created_at'=> Carbon::now()->subDays(rand(0, 30)),
        ];
    }
}
