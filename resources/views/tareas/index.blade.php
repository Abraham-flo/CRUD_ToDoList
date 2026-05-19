@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 mt-2">
    <h2 class="text-navy fw-bold" style="letter-spacing: -0.5px; color: #0A2540 !important;">Mis Tareas</h2>
</div>

{{-- Mensaje de éxito --}}
@if(session('exito'))
    <div class="alert alert-success alert-dismissible shadow-sm fade show border-0 p-3 mb-4" role="alert" style="background-color: #ECFDF5; color: #065F46; border-radius: 10px;">
        ✅ {{ session('exito') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- PANEL DE BÚSQUEDA Y FILTROS TOTALMENTE RESPONSIVO --}}
<div class="card card-custom mb-4" style="border: 1px solid #E2E8F0; border-radius: 12px; background-color: #ffffff;">
    <div class="card-body p-4">
        <form method="GET" action="/tareas">
            <div class="row g-3 align-items-end">
                
                {{-- Filtro por palabra clave --}}
                <div class="col-12 col-md-5">
                    <label class="form-label fw-semibold mb-2" style="font-size: 0.9rem; color: #0A2540;">Buscar por palabra clave</label>
                    <input type="text" name="busqueda" class="form-control" value="{{ $busqueda }}" placeholder="Ej. reporte, comprar, junta..." style="border-radius: 8px; padding: 0.65rem 1rem; font-size: 0.9rem; border: 1px solid #CBD5E1; height: 44px !important;">
                </div>
                
                {{-- Filtro selector por estado --}}
                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold mb-2" style="font-size: 0.9rem; color: #0A2540;">Filtrar por estado</label>
                    <select name="estado" class="form-select" style="border-radius: 8px; padding: 0.65rem 1rem; font-size: 0.9rem; border: 1px solid #CBD5E1; height: 44px !important;">
                        <option value="">-- Todos los estados --</option>
                        @foreach(['pendiente', 'en_progreso', 'completada'] as $op)
                            @php
                                $nombres_estados = [
                                    'pendiente' => '⏳ Pendiente',
                                    'en_progreso' => '🔄 En progreso',
                                    'completada' => '✅ Completada'
                                ];
                            @endphp
                            <option value="{{ $op }}" {{ $estado == $op ? 'selected' : '' }}>
                                {{ $nombres_estados[$op] }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                {{-- Botones de búsqueda con alineación perfecta --}}
                <div class="col-12 col-md-3">
                    <div class="d-flex gap-2" style="height: 44px !important;">
                        <button type="submit" class="btn btn-navy fw-bold shadow-sm h-100" style="border-radius: 8px; font-size: 0.9rem; background-color: #0A2540 !important; color: white !important; border: none; flex: 1;">🔍 Buscar</button>
                        <a href="/tareas" class="btn btn-clear-blue h-100 fw-semibold" style="flex: 1;">Limpiar</a>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>

{{-- METADATOS DE LA CONSULTA --}}
<div class="mb-3 px-1">
    <p class="text-muted mb-0 small fw-medium">
        📊 {{ $tareas->count() }} tarea(s) encontrada(s).
    </p>
</div>

{{-- TABLA CON FILOS REDONDEADOS Y ENCABEZADO FORZADO EN AZUL NAVY --}}
<div class="card card-custom" style="border: 1px solid #E2E8F0; border-radius: 14px !important; overflow: hidden !important; background-color: #ffffff;">
    <div class="card-body p-0">
        @if($tareas->isEmpty())
            <div class="text-center py-5 px-4">
                @if($busqueda || $estado)
                    <h5 class="text-secondary fw-semibold mb-2">No se encontraron tareas con esos criterios.</h5>
                    <p class="text-muted small mb-0">Intenta modificando la palabra clave o limpiando los filtros actuales.</p>
                @else
                    <h5 class="text-secondary fw-semibold mb-3">No hay tareas todavía.</h5>
                    <p class="text-muted small mb-4">¡Anímate a crear la primera para empezar a organizar tu día!</p>
                    <a href="/tareas/create" class="btn btn-orange px-4 py-2 fw-bold shadow-sm" style="border-radius: 8px;">Crear mi primera tarea</a>
                @endif
            </div>
        @else
            <div class="table-responsive" style="border-radius: 14px !important; overflow: hidden !important;">
                <table class="table table-hover mb-0 align-middle" style="border-collapse: collapse !important;">
                    <thead>
                        <tr>
                            <th class="py-3 px-4 fw-semibold text-white" style="background-color: #0A2540 !important; font-size: 0.9rem; width: 25%; min-width: 150px; border: none !important;">Título</th>
                            <th class="py-3 px-4 fw-semibold text-white" style="background-color: #0A2540 !important; font-size: 0.9rem; width: 45%; min-width: 250px; border: none !important;">Descripción</th>
                            <th class="py-3 px-4 fw-semibold text-white text-center" style="background-color: #0A2540 !important; font-size: 0.9rem; width: 15%; min-width: 130px; border: none !important;">Estado</th>
                            <th class="py-3 px-4 fw-semibold text-white text-center" style="background-color: #0A2540 !important; font-size: 0.9rem; width: 15%; min-width: 160px; border: none !important;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tareas as $tarea)
                        <tr style="border-bottom: 1px solid #E2E8F0; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#F8FAFC'" onmouseout="this.style.backgroundColor='transparent'">
                            <td class="px-4 py-3 fw-bold" style="color: #0A2540 !important; font-size: 0.95rem; border: none !important;">{{ $tarea->titulo }}</td>
                            
                            {{-- Celda de descripción optimizada: ahora permite romper líneas hacia abajo de forma limpia --}}
                            <td class="px-4 py-3 text-muted" style="font-size: 0.9rem; word-break: break-word; border: none !important;">
                                {{ $tarea->descripcion ?? 'Sin descripción' }}
                            </td>
                            
                            <td class="px-4 py-3 text-center" style="border: none !important;">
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
                                <span class="badge bg-{{ $colores[$tarea->estado] }} px-3 py-2 rounded-pill shadow-sm fw-semibold" style="font-size: 0.8rem;">
                                    {{ $iconos[$tarea->estado] }} {{ ucfirst(str_replace('_', ' ', $tarea->estado)) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center" style="border: none !important;">
                                <div class="d-flex justify-content-center align-items-center gap-2">
                                    <a href="/tareas/{{ $tarea->id }}/edit" class="btn btn-orange btn-table-action text-white shadow-sm d-inline-flex align-items-center">
                                        <span class="me-1">✏️</span> Editar
                                    </a>
                                    <form method="POST" action="/tareas/{{ $tarea->id }}" onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta tarea?')" class="m-0 d-inline-flex">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger-custom btn-table-action shadow-sm d-inline-flex align-items-center">
                                            <span class="me-1">🗑️</span> Eliminar
                                        </button>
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