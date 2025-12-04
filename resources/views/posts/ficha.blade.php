<div style="margin-top: 20px;">
    <a href="{{ route('posts.index') }}" style="color: blue; text-decoration: none;">← Volver al listado</a>
    
    @auth
    @if(auth()->id() === $post->usuario_id)
        <a href="{{ route('posts.edit', $post->id) }}" 
           style="margin-left: 15px; color: #007bff; text-decoration: none;">
            Editar
        </a>
        
        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display: inline; margin-left: 15px;">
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