@extends('layouts.app')

@section('title', 'Lista de Registros')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="mb-0" style="color: #667eea;">
                        <i class="bi bi-person-lines-fill"></i> Lista de Registros
                    </h3>
                    <a href="{{ route('registros.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Nuevo Registro
                    </a>
                </div>
            </div>

            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($registros->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Edad</th>
                                    <th>Comentarios</th>
                                    <th>Fecha Creación</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($registros as $registro)
                                    <tr>
                                        <td><span class="badge bg-secondary">#{{ $registro->id }}</span></td>
                                        <td>
                                            <i class="bi bi-person-circle me-2"></i>
                                            {{ $registro->nombre }}
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                {{ $registro->edad }} años
                                            </span>
                                        </td>
                                        <td>
                                            @if($registro->comentarios)
                                                <small>{{ Str::limit($registro->comentarios, 50) }}</small>
                                            @else
                                                <span class="text-muted">Sin comentarios</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $registro->created_at->format('d/m/Y') }}
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('registros.show', $registro) }}" 
                                                   class="btn btn-sm btn-outline-primary action-btn"
                                                   title="Ver">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('registros.edit', $registro) }}" 
                                                   class="btn btn-sm btn-outline-warning action-btn"
                                                   title="Editar">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('registros.destroy', $registro) }}" 
                                                      method="POST" class="d-inline delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-outline-danger action-btn"
                                                            title="Eliminar">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-center mt-4">
                        {{ $registros->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="bi bi-people display-1 text-muted"></i>
                        </div>
                        <h4 class="text-muted mb-3">No hay registros aún</h4>
                        <p class="text-muted mb-4">Comienza agregando tu primer registro</p>
                        <a href="{{ route('registros.create') }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-plus-circle"></i> Crear Primer Registro
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection