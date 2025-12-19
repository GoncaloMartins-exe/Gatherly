<?php

namespace Database\Factories;

use App\Models\File;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class FileFactory extends Factory
{
    protected $model = File::class;

    public function definition(): array
    {
        $isImage = $this->faker->boolean(60);
        $ext = $isImage ? 'jpg' : 'pdf';
        $mime = $isImage ? 'image/jpeg' : 'application/pdf';

        return [
            'name' => $this->faker->words(3, true) . '.' . $ext,
            'path' => 'seed/files/' . $this->faker->uuid() . '.' . $ext, 
            'mime_type' => $mime,
            'event_id' => Event::factory(),
            'user_id' => User::factory(),
            'uploaded_at' => now(),
        ];
    }
}