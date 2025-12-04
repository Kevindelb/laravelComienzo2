@extends('plantilla')

@section('titulo', 'inicio')

@section('contenido')
    <h1>Listado de posts</h1>


@foreach($posts as $post)
    <div style="border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 5px;">
        <h3>
            {{ $post->titulo }} 
            @if($post->usuario)
                <span style="color: #666; font-size: 0.9em;">({{ $post->usuario->login }})</span>
            @endif
        </h3>

        <p>{{ Str::limit($post->contenido, 500) }}</p>
        
        <a href="{{ route('posts.show', $post->id) }}" style="color: blue; text-decoration: none;">Ver</a>
        
        @auth
        @if(auth()->id() === $post->usuario_id)
        <!-- Botón de editar -->
        <a href="{{ route('posts.edit', $post->id) }}" 
           style="margin-left: 10px; color: #007bff; text-decoration: none;">
            Editar
        </a>
        
      
        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display: inline; margin-left: 10px;">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('¿Estás seguro que quieres eliminar este post?')" 
                    style="background-color: #dc3545; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 3px;">
                Eliminar
            </button>
        </form>

      

    @endif
    
    @endauth
    
    </div>
    
@endforeach
@endsection