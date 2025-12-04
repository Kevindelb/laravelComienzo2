@extends('plantilla')

@section('titulo', 'Crear post')

@section('contenido')
    <h1>Crear nuevo post</h1>
    
    <form action="{{ route('posts.store') }}" method="POST" style="max-width: 600px;">
        @csrf
        
        <div style="margin-bottom: 15px;">
            <label for="titulo" style="display: block; margin-bottom: 5px; font-weight: bold;">
                Título:
            </label>
            <input 
                type="text" 
                name="titulo" 
                id="titulo" 
                value="{{ old('titulo') }}"
                style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            
            @error('titulo')
                <span style="color: red; font-size: 0.9em;">{{ $message }}</span>
            @enderror
        </div>
        
        <div style="margin-bottom: 15px;">
            <label for="contenido" style="display: block; margin-bottom: 5px; font-weight: bold;">
                Contenido:
            </label>
            <textarea 
                name="contenido" 
                id="contenido" 
                rows="8"
                style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">{{ old('contenido') }}</textarea>
            
            @error('contenido')
                <span style="color: red; font-size: 0.9em;">{{ $message }}</span>
            @enderror
        </div>
        
        <div style="margin-top: 20px;">
            <button 
                type="submit" 
                style="background-color: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;">
                Crear post
            </button>
            <a href="{{ route('posts.index') }}" style="margin-left: 10px; color: #666;">Cancelar</a>
        </div>
    </form>
@endsection