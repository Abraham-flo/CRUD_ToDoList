@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-8">
        <div class="card card-custom">
            <div class="card-header bg-navy text-white text-center py-3">
                <h4 class="mb-0">✏️ Editar Tarea</h4>
            </div>
            <div class="card-body p-4 p-md-5">
                <form method="POST" action="/tareas/{{ $tarea->id }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold text-navy">Título de la tarea <span class="text-danger">*</span></label>
                        <input type="text" name="titulo" class="form-control form-control-lg @error('titulo') is-invalid @enderror" value="{{ old('titulo', $tarea->titulo) }}" required>
                        @error('titulo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold text-navy">Descripción detallada</label>
                        <textarea name="descripcion" class="form-control" rows="4">{{ old('descripcion', $tarea->descripcion) }}</textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold text-navy">Estado actual <span class="text-danger">*</span></label>
                        <select name="estado" class="form-select form-select-lg">
                            <option value="pendiente" {{ old('estado', $tarea->estado) == 'pendiente' ? 'selected' : '' }}>⏳ Pendiente</option>
                            <option value="en_progreso" {{ old('estado', $tarea->estado) == 'en_progreso' ? 'selected' : '' }}>🔄 En progreso</option>
                            <option value="completada" {{ old('estado', $tarea->estado) == 'completada' ? 'selected' : '' }}>✅ Completada</option>
                        </select>
                    </div>
                    
                    <hr class="text-muted my-4">
                    
                    <div class="d-flex justify-content-end gap-3">
                        <a href="/tareas" class="btn btn-light border px-4 py-2">Cancelar</a>
                        <button type="submit" class="btn btn-orange px-4 py-2">Actualizar Tarea</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection