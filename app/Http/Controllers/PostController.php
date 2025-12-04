<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use App\Http\Requests\PostRequest;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    
    /**
     * Mostrar listado de posts
     */
    public function index()
    {
        // Cargar posts con sus usuarios en una sola consulta
        $posts = Post::with('usuario')
                     ->orderBy('titulo', 'asc')
                     ->paginate(5);
        
        return view('posts.listado', compact('posts'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Almacenar un nuevo post
     */
public function store(PostRequest $request)
{
    // Crear el post con el usuario autenticado
    Post::create([
        'titulo' => $request->titulo,
        'contenido' => $request->contenido,
        'usuario_id' => Auth::id(), // Usuario autenticado
    ]);
    
    return redirect()->route('posts.index')
                     ->with('success', 'Post creado exitosamente.');
}

/**
     * Mostrar un post específico
     */
    public function show($id)
    {
        // Cargar el post con su usuario
        $post = Post::with('usuario')->findOrFail($id);
        
        return view('posts.ficha', compact('post'));
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit($id)
{
    $post = Post::findOrFail($id);
    
    // Verificar que el usuario autenticado sea el dueño del post
    if ($post->usuario_id !== Auth::id()) {
        abort(403, 'No tienes permiso para editar este post.');
    }
    
    return view('posts.editar', compact('post'));
}


    /**
     * Eliminar un post
     */
   public function destroy($id)
{
    $post = Post::findOrFail($id);
    
    // Verificar que el usuario autenticado sea el dueño del post
    if ($post->usuario_id !== Auth::id()) {
        abort(403, 'No tienes permiso para eliminar este post.');
    }
    
    $post->delete();
    
    return redirect()->route('posts.index');
}
    
    
    
    public function update(PostRequest $request, $id)
{
    $post = Post::findOrFail($id);
    
    // Verificar que el usuario autenticado sea el dueño del post
    if ($post->usuario_id !== Auth::id()) {
        abort(403, 'No tienes permiso para actualizar este post.');
    }
    
    $post->update([
        'titulo' => $request->titulo,
        'contenido' => $request->contenido,
    ]);
    
    return redirect()->route('posts.index');
}
    
};
