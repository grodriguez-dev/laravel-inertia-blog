<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Generamos un título falso (una oración de unas 4 a 6 palabras)
        $title = $this->faker->sentence(5);

        return [
            // 🔗 Selecciona un ID aleatorio de los usuarios existentes en la DB
            'user_id' => User::inRandomOrder()->first()->id ?? User::factory(),
            
            // 🔗 Selecciona un ID aleatorio de las categorías que ya sembramos
            'category_id' => Category::inRandomOrder()->first()->id,
            
            'title' => $title,
            
            // Genera el slug automático basándose en el título inventado
            'slug' => Str::slug($title),
            
            // Genera 5 párrafos largos de texto simulado unidos por saltos de línea
            'content' => $this->faker->paragraphs(5, true),
            
            // Por ahora dejamos la imagen como null, luego programaremos la subida real
            'image_path' => null,
        ];
    }
}
