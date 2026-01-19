@extends('layouts.app')

@section('title', 'Detalles del Registro')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="mb-0" style="color: #667eea;">
                        <i class="bi bi-person-badge"></i> Detalles del Registro
                    </h3>
                    <div>
                        <a href="{{ route('registros.edit', $registro) }}" 
                           class="btn btn-warning me-2">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                        <a href="{{ route('registros.index') }}" 
                           class="btn btn-outline-secondary">
                            <i class="bi bi-list"></i> Lista
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center mb-4">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 120px; height: 120px; background: linear-gradient(45deg, #667eea, #764ba2);">
                            <i class="bi bi-person-fill display-4 text-white"></i>
                        </div>
                    </div>
                    
                    <div class="col-md-8">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-1">
                                    <i class="bi bi-tag"></i> ID del Registro
                                </h6>
                                <p class="h4">
                                    <span class="badge bg-secondary">#{{ $registro->id }}</span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-1">
                                    <i class="bi bi-calendar-event"></i> Fecha de Creación
                                </h6>
                                <p class="h6">{{ $registro->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="mb-4">
                            <h6 class="text-muted mb-2">
                                <i class="bi bi-person"></i> Nombre Completo
                            </h6>
                            <p class="h5 fw-bold">{{ $registro->nombre }}</p>
                        </div>
                        
                        <div class="mb-4">
                            <h6 class="text-muted mb-2">
                                <i class="bi bi-calendar"></i> Edad
                            </h6>
                            <p class="h4">
                                <span class="badge bg-info" style="font-size: 1.2rem;">
                                    {{ $registro->edad }} años
                                </span>
                            </p>
                        </div>
                        
                        <div class="mb-4">
                            <h6 class="text-muted mb-2">
                                <i class="bi bi-chat-left-text"></i> Comentarios
                            </h6>
                            @if($registro->comentarios)
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <p class="mb-0">{{ $registro->comentarios }}</p>
                                    </div>
                                </div>
                            @else
                                <p class="text-muted fst-italic">Sin comentarios registrados</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between">
                    <small class="text-muted">
                        Última actualización: {{ $registro->updated_at->diffForHumans() }}
                    </small>
                    <a href="{{ route('registros.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Nuevo Registro
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection