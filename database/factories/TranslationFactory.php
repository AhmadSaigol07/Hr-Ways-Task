<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TranslationFactory extends Factory
{
    public function definition()
    {
        $locales = ['en', 'fr', 'es', 'de', 'it'];
        $groups = ['web', 'mobile', 'desktop', 'admin', 'auth'];
        
        return [
            'group' => $this->faker->randomElement($groups),
            'key' => $this->faker->unique()->word . '.' . $this->faker->word,
            'text' => $this->faker->sentence,
            'locale' => $this->faker->randomElement($locales),
        ];
    }
}