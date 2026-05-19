@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 mt-2">
    <h2 class="text-navy fw-bold" style="letter-spacing: -0.5px; color: #0A2540 !important;">Crear Nueva Tarea</h2>
    <a href="/tareas" class="btn btn-clear-blue px-3 py-2 fw-semibold" style="border-radius: 8px; font-size: 0.9rem;">📋 Volver a la lista</a>
</div>

{{-- PANEL DEL FORMULARIO --}}
<div class="card card-custom" style="border: 1px solid #E2E8F0; border-radius: 12px; background-color: #ffffff;">
    <div class="card-body p-4">
        <form method="POST" action="/tareas">
            @csrf

            <div class="row g-4">
                {{-- Campo Título --}}
                <div class="col-12 col-md-8">
                    <label class="form-label fw-semibold mb-2" style="font-size: 0.9rem; color: #0A2540;">Título de la tarea</label>
                    <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror" value="{{ old('titulo') }}" placeholder="Ej. Práctica de Laboratorio" style="border-radius: 8px; padding: 0.65rem 1rem; font-size: 0.9rem; border: 1px solid #CBD5E1;" required>
                    @error('titulo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Campo Estado --}}
                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold mb-2" style="font-size: 0.9rem; color: #0A2540;">Estado Inicial</label>
                    <select name="estado" class="form-select @error('estado') is-invalid @enderror" style="border-radius: 8px; padding: 0.65rem 1rem; font-size: 0.9rem; border: 1px solid #CBD5E1;" required>
                        <option value="pendiente" {{ old('estado') == 'pendiente' ? 'selected' : '' }}>⏳ Pendiente</option>
                        <option value="en_progreso" {{ old('estado') == 'en_progreso' ? 'selected' : '' }}>🔄 En progreso</option>
                        <option value="completada" {{ old('estado') == 'completada' ? 'selected' : '' }}>✅ Completada</option>
                    </select>
                    @error('estado')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Campo Descripción --}}
                <div class="col-12">
                    <label class="form-label fw-semibold mb-2" style="font-size: 0.9rem; color: #0A2540;">Descripción detallada (Opcional)</label>
                    <textarea name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" rows="4" placeholder="Escribe aquí los detalles o notas adicionales de la actividad..." style="border-radius: 8px; padding: 0.65rem 1rem; font-size: 0.9rem; border: 1px solid #CBD5E1; height: auto !important;">{{ old('descripcion') }}</textarea>
                    @error('descripcion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Botón de Guardar --}}
                <div class="col-12 d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-orange fw-bold px-4 py-2.5 shadow-sm" style="border-radius: 8px; font-size: 0.95rem; background-color: #FF6600 !important; color: white !important; border: none;">
                        💾 Guardar nueva tarea
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>
@endsection