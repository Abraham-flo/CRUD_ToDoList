@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 mt-4">
    <h2 class="text-navy fw-bold">Mis Tareas</h2>
</div>

{{-- Mensaje de éxito --}}
@if(session('exito'))
    <div class="alert alert-success alert-dismissible shadow-sm fade show" role="alert">
        ✅ {{ session('exito') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card card-custom">
    <div class="card-body p-0">
        {{-- Si no hay tareas --}}
        @if($tareas->isEmpty())
            <div class="text-center py-5">
                <h4 class="text-muted mb-3">No hay tareas todavía.</h4>
                <p class="text-muted mb-4">¡Anímate a crear la primera para empezar a organizar tu día!</p>
                <a href="/tareas/create" class="btn btn-orange px-4 py-2">Crear mi primera tarea</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="bg-navy text-white">
                        <tr>
                            <th class="py-3 px-4 border-0">Título</th>
                            <th class="py-3 px-4 border-0">Descripción</th>
                            <th class="py-3 px-4 border-0">Estado</th>
                            <th class="py-3 px-4 border-0 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tareas as $tarea)
                        <tr>
                            <td class="px-4 fw-bold text-navy">{{ $tarea->titulo }}</td>
                            <td class="px-4 text-muted">{{ $tarea->descripcion ?? 'Sin descripción' }}</td>
                            <td class="px-4">
                                @php
                                    $colores = [
                                        'pendiente' => 'secondary',
                                        'en_progreso' => 'warning text-dark',
                                        'completada' => 'success',
                                    ];
                                    $iconos = [
                                        'pendiente' => '⏳',
                                        'en_progreso' => '🔄',
                                        'completada' => '✅',
                                    ];
                                @endphp
                                <span class="badge bg-{{ $colores[$tarea->estado] }} px-3 py-2 rounded-pill shadow-sm">
                                    {{ $iconos[$tarea->estado] }} {{ ucfirst(str_replace('_', ' ', $tarea->estado)) }}
                                </span>
                            </td>
                            <td class="px-4 text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="/tareas/{{ $tarea->id }}/edit" class="btn btn-sm btn-orange text-white shadow-sm px-3">✏️ Editar</a>
                                    
                                    <form method="POST" action="/tareas/{{ $tarea->id }}" onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta tarea?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger shadow-sm px-3">🗑️ Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection