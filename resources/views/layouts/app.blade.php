<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F8FAFC; color: #1E293B; }
        .bg-navy { background-color: #0A2540 !important; }
        .text-navy { color: #0A2540 !important; }
        
        /* Botones Principales del Sistema */
        .btn-navy { background-color: #0A2540 !important; color: white !important; transition: background-color 0.2s; border: none; }
        .btn-navy:hover { background-color: #061727 !important; }
        .btn-orange { background-color: #FF6600 !important; color: white !important; transition: background-color 0.2s; border: none; }
        .btn-orange:hover { background-color: #CC5200 !important; }
        .card-custom { border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.02); border: none; }
        
        /* BOTÓN LIMPIAR: Fondo blanco y borde azul navy con hover azul tenue */
        .btn-clear-blue {
            border: 1px solid #0A2540 !important;
            color: #0A2540 !important;
            background-color: #ffffff !important;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 0.9rem;
            text-decoration: none;
        }
        .btn-clear-blue:hover {
            background-color: rgba(10, 37, 64, 0.05) !important;
            color: #061727 !important;
            border-color: #061727 !important;
        }

        /* GEOMETRÍA HORIZONTAL RECTANGULAR PARA LOS BOTONES DE LA TABLA */
        .btn-table-action {
            font-size: 0.85rem !important;
            font-weight: 600 !important;
            border-radius: 6px !important;
            padding: 0.4rem 0.85rem !important; /* Mantiene la forma delgada y rectangular original */
            text-decoration: none !important;
            transition: all 0.2s ease;
            white-space: nowrap !important;
        }
        
        /* Botón eliminar con fondo blanco e interactividad en rojo tenue */
        .btn-outline-danger-custom {
            border: 1px solid #DC3545 !important;
            color: #DC3545 !important;
            background-color: #ffffff !important;
        }
        .btn-outline-danger-custom:hover {
            background-color: rgba(220, 53, 69, 0.05) !important;
            color: #BB2D3B !important;
            border-color: #BB2D3B !important;
        }
        
        /* Contenedor fluido para aprovechamiento completo de pantallas grandes */
        .main-container-fluid-custom {
            width: 96% !important;
            max-width: 1800px !important; 
            margin-left: auto !important;
            margin-right: auto !important;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark bg-navy shadow-sm py-3">
        <div class="container-fluid main-container-fluid-custom px-3">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="/tareas" style="font-size: 1.25rem; letter-spacing: -0.5px; color: white !important;">
                📋 To-Do List
            </a>
            <a href="/tareas/create" class="btn btn-orange fw-bold px-3 py-2" style="border-radius: 8px; font-size: 0.9rem;">+ Nueva tarea</a>
        </div>
    </nav>

    <div class="container-fluid main-container-fluid-custom my-5 px-3">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>