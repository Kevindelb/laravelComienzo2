<nav style="background-color: #333; padding: 1rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; max-width: 1200px; margin: 0 auto;">
        <ul style="list-style: none; margin: 0; padding: 0; display: flex; gap: 20px;">
            <li><a href="{{ route('inicio') }}" style="color: white; text-decoration: none;">Inicio</a></li>
            <li><a href="{{ route('posts.index') }}" style="color: white; text-decoration: none;">Listado de posts</a></li>
            
            @auth
                <li><a href="{{ route('posts.create') }}" style="color: white; text-decoration: none;">Crear post</a></li>
            @endauth
        </ul>

        <div style="display: flex ; align-items: center; gap: 15px;">
            @auth
                <span style="color: white; margin-right: 15px;">
                    {{ auth()->user()->login }}
                </span>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" style="background-color: #dc3545; color: white; border: none; padding: 5px 15px; cursor: pointer; border-radius: 3px;">
                        Cerrar sesión
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" style="color: white; text-decoration: none; background-color: #007bff; padding: 5px 15px; border-radius: 3px;">
                    Iniciar sesión
                </a>
            @endauth
          
        <p style='color: white;'>Fecha actual: {{ fechaActual() }}</p>
    
        </div>
    </div>
</nav>