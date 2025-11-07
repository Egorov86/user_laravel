<?php

namespace Database\Factories;


use App\Models\UserImages;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserImages>
 */
class UserImagesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'path' => $this->faker->image(storage_path('app/public/images'), 640, 480, null, false),
        ];
    }
}

