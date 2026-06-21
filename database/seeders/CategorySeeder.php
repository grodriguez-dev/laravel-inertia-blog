<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Definimos nuestra lista de categorías iniciales
        $categories = [
            'Desarrollo Web',
            'Comida',
            'Videojuegos',
            'Programación Backend',
            'Programación Frontend'
        ];

        // 2. Recorremos el arreglo e insertamos cada una en la base de datos MySQL
        foreach ($categories as $category) {
            Category::create([
                'name' => $category,
                // Str::slug convierte "Desarrollo Web" en "desarrollo-web" automáticamente
                'slug' => Str::slug($category), 
            ]);
        }
    }
}
