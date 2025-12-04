@extends('plantilla')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <div style="max-width: 400px; margin: 50px auto;">
        <h1>Iniciar sesión</h1>
        
        @if ($errors->any())
            <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            
            <div style="margin-bottom: 15px;">
                <label for="login" style="display: block; margin-bottom: 5px; font-weight: bold;">
                    Usuario:
                </label>
                <input 
                    type="text" 
                    name="login" 
                    id="login" 
                    value="{{ old('login') }}"
                    style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"
                    autofocus>
            </div>
            
            <div style="margin-bottom: 15px;">
                <label for="password" style="display: block; margin-bottom: 5px; font-weight: bold;">
                    Contraseña:
                </label>
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            
            <div>
                <button 
                    type="submit" 
                    style="width: 100%; background-color: #007bff; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px;">
                    Iniciar sesión
                </button>
            </div>
        </form>
        
        <div style="margin-top: 15px; text-align: center; color: #666; font-size: 0.9em;">
            <p><strong>Usuarios de prueba:</strong></p>
            <p>Usa cualquier usuario generado. El password es igual al login.</p>
        </div>
    </div>
@endsection