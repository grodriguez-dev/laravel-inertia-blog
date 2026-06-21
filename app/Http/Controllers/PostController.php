<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // 1. Traemos los posts optimizados con sus relaciones ordenados del más nuevo al más viejo
        $posts = Post::with(['category', 'user'])
            ->latest()
            ->get();

        // 2. Traemos las categorías limpias (las necesitaremos para el formulario de creación)
        $categories = Category::all();

        // 3. Renderizamos el componente Vue inyectándole ambos arreglos
        return Inertia::render('Posts/Index', [
            'posts' => $posts,
            'categories' => $categories
        ]);
    }

    public function store(Request $request){
        // 1. Añadimos la validación estricta para la imagen
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|max:255|unique:posts,title',
            'content'     => 'required|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Máximo 2MB
        ]);

        $imagePath = null;

        // 2. Si el usuario subió una imagen, la procesamos
        if ($request->hasFile('image')) {
            // Guarda la imagen en storage/app/public/posts y genera un nombre único aleatorio
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        // 3. Guardamos en MySQL
        Post::create([
            'user_id'     => $request->user()->id,
            'category_id' => $validated['category_id'],
            'title'       => $validated['title'],
            'slug'        => Str::slug($validated['title']),
            'content'     => $validated['content'],
            'image_path'  => $imagePath, // Guardará algo como: "posts/abc123xyz.jpg"
        ]);

        return redirect()->route('posts.index');
    }

    // 🌟 MÉTODO PARA ACTUALIZAR EL POST
    public function update(Request $request, Post $post){
        // Validamos (el título es único excepto para este post que editamos)
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|max:255|unique:posts,title,' . $post->id,
            'content'     => 'required|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = $post->image_path;

        // Si el usuario seleccionó una foto nueva
        if ($request->hasFile('image')) {
            // 1. Borramos la foto anterior del disco duro si existía
            if ($post->image_path) {
                Storage::disk('public')->delete($post->image_path);
            }
            // 2. Guardamos la nueva foto
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        $post->update([
            'category_id' => $validated['category_id'],
            'title'       => $validated['title'],
            'slug'        => Str::slug($validated['title']),
            'content'     => $validated['content'],
            'image_path'  => $imagePath,
        ]);

        return redirect()->route('posts.index');
    }

    // 🌟 MÉTODO PARA BORRAR EL POST
    public function destroy(Post $post){
        // Si el post tenía una imagen de portada, la borramos del disco duro primero
        if ($post->image_path) {
            Storage::disk('public')->delete($post->image_path);
        }

        // Borramos el registro de MySQL
        $post->delete();

        return redirect()->route('posts.index');
    }
}
