<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Recipe;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Job>
 */
class RecipeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $recipe_name_1 = ['spaghetti', 'macaroni', 'rice', 'soup', 'baked potatoes'];
        $recipe_name_2 = ['meatballs', 'mushrooms', 'salmon', 'broccoli', 'chicken'];

        return [
            'title' => $recipe_name_1[array_rand($recipe_name_1)] . ' with ' . $recipe_name_2[array_rand($recipe_name_2)],
            'image_path' => 'images/recipes/1.jpg',
            'preparation_time' => random_int(1, 12)*5,
            'description' => 'lorem ipsum',
            'user_id' => User::factory()
        ];
    }
}
