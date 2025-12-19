<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => Hash::make('password'),
            'profile_picture' => null, 
            'bio' => $this->faker->text(150),
            'is_blocked' => $this->faker->boolean(5),
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
    
    // Estado para Admin
    public function admin(): static
    {
        return $this->afterCreating(function (User $user) {
            $user->roles()->syncWithoutDetaching([2]); 
        });
    }

    // Estado Padrão 
    public function configure()
    {
        return $this->afterCreating(function (User $user) {

            if ($user->roles()->count() == 0) {
                $user->roles()->syncWithoutDetaching([1]);
            }
        });
    }
}