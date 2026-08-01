<?php

namespace Database\Factories;

use App\Models\Utilisateur;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Utilisateur>
 */
class UtilisateurFactory extends Factory
{
    protected static ?string $motDePasse;

    public function definition(): array
    {
        return [
            'nom' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'mot_de_passe' => static::$motDePasse ??= 'motdepasse',
            'bio' => fake()->optional(0.7)->text(180),
            'localisation' => fake()->optional(0.8)->city().' '.fake()->optional(0.5)->randomElement(['France', 'Belgique', 'Suisse', 'Canada']),
            'role' => 'membre',
            'est_suspendu' => false,
            'remember_token' => Str::random(10),
        ];
    }

    public function administrateur(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'administrateur',
        ]);
    }

    public function suspendu(): static
    {
        return $this->state(fn (array $attributes) => [
            'est_suspendu' => true,
        ]);
    }
}
