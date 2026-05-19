<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use Illuminate\Http\Request;

class TareaController extends Controller
{
    // READ - Lista todas las tareas con búsqueda y filtros aplicados
    public function index(Request $request)
    {
        // Capturar los parámetros opcionales enviados por la URL
        $busqueda = $request->input('busqueda');
        $estado = $request->input('estado');

        // Inicializar el constructor de consultas de Eloquent
        $tareas = Tarea::query()
            // Filtrar por coincidencia parcial en título o descripción si el usuario escribió texto
            ->when($busqueda, function ($query, $busqueda) {
                $query->where(function ($subQuery) use ($busqueda) {
                    $subQuery->where('titulo', 'LIKE', '%' . $busqueda . '%')
                             ->orWhere('descripcion', 'LIKE', '%' . $busqueda . '%');
                });
            })
            // Filtrar por el estado seleccionado si no se dejó la opción vacía
            ->when($estado, function ($query, $estado) {
                $query->where('estado', $estado);
            })
            // Ordenar los resultados cronológicamente de forma descendente
            ->orderBy('created_at', 'desc')
            // Ejecutar la consulta en la base de datos
            ->get();

        // Enviar las variables a la vista index para renderizar la tabla y mantener los filtros fijos
        return view('tareas.index', compact('tareas', 'busqueda', 'estado'));
    }

    // CREATE - Retorna la vista con el formulario de creación vacío
    public function create()
    {
        return view('tareas.create');
    }

    // STORE - Procesa la validación y almacena una nueva tarea en la base de datos
    public function store(Request $request)
    {
        // Validar los datos del formulario de manera directa y segura
        $request->validate([
            'titulo' => 'required|max:200',
            'descripcion' => 'nullable|max:500',
            'estado' => 'required|in:pendiente,en_progreso,completada',
        ]);

        // Guardar el registro utilizando asignación masiva segura
        Tarea::create([
            'titulo' => $request->input('titulo'),
            'descripcion' => $request->input('descripcion'),
            'estado' => $request->input('estado'),
        ]);

        return redirect('/tareas')->with('exito', 'Tarea creada correctamente.');
    }

    // EDIT - Recupera el registro por ID y carga el formulario de edición
    public function edit($id)
    {
        $tarea = Tarea::findOrFail($id);
        return view('tareas.edit', compact('tarea'));
    }

    // UPDATE - Valida los cambios y actualiza el registro específico en la base de datos
    public function update(Request $request, $id)
    {
        $tarea = Tarea::findOrFail($id);
        
        $request->validate([
            'titulo' => 'required|max:200',
            'estado' => 'required|in:pendiente,en_progreso,completada',
            'descripcion' => 'nullable|max:500',
        ]);

        $tarea->update([
            'titulo' => $request->input('titulo'),
            'descripcion' => $request->input('descripcion'),
            'estado' => $request->input('estado'),
        ]);

        return redirect('/tareas')->with('exito', 'Tarea actualizada correctamente.');
    }

    // DESTROY - Remueve de forma permanente la tarea seleccionada del sistema
    public function destroy($id)
    {
        $tarea = Tarea::findOrFail($id);
        $tarea->delete();
        
        return redirect('/tareas')->with('exito', 'Tarea eliminada correctamente.');
    }
}