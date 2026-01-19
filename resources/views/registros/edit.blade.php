@extends('layouts.app')

@section('title', 'Editar Registro')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="mb-0" style="color: #667eea;">
                        <i class="bi bi-pencil-square"></i> Editar Registro #{{ $registro->id }}
                    </h3>
                    <a href="{{ route('registros.show', $registro) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Cancelar
                    </a>
                </div>
            </div>

            <div class="card-body">
                <form action="{{ route('registros.update', $registro) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nombre" class="form-label fw-bold">
                                    <i class="bi bi-person"></i> Nombre Completo
                                </label>
                                <input type="text" 
                                       class="form-control @error('nombre') is-invalid @enderror" 
                                       id="nombre" 
                                       name="nombre" 
                                       value="{{ old('nombre', $registro->nombre) }}" 
                                       placeholder="Ingresa el nombre"
                                       required>
                                @error('nombre')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edad" class="form-label fw-bold">
                                    <i class="bi bi-calendar"></i> Edad
                                </label>
                                <input type="number" 
                                       class="form-control @error('edad') is-invalid @enderror" 
                                       id="edad" 
                                       name="edad" 
                                       value="{{ old('edad', $registro->edad) }}" 
                                       min="1" 
                                       max="150"
                                       placeholder="Ingresa la edad"
                                       required>
                                @error('edad')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="comentarios" class="form-label fw-bold">
                            <i class="bi bi-chat-left-text"></i> Comentarios
                        </label>
                        <textarea class="form-control @error('comentarios') is-invalid @enderror" 
                                  id="comentarios" 
                                  name="comentarios" 
                                  rows="4" 
                                  placeholder="Agrega algún comentario (opcional)">{{ old('comentarios', $registro->comentarios) }}</textarea>
                        @error('comentarios')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-text">Máximo 500 caracteres</div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('registros.show', $registro) }}" 
                           class="btn btn-outline-secondary me-md-2">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Actualizar Registro
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection