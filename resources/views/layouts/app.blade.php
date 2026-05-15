<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>To-Do List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .bg-navy { background-color: #0A2540 !important; }
        .text-navy { color: #0A2540 !important; }
        .btn-navy { background-color: #0A2540; color: white; border: none; transition: 0.3s; }
        .btn-navy:hover { background-color: #061727; color: white; transform: translateY(-1px); }
        .btn-orange { background-color: #FF6600; color: white; border: none; transition: 0.3s; }
        .btn-orange:hover { background-color: #CC5200; color: white; transform: translateY(-1px); }
        .card-custom { border-radius: 12px; border: none; box-shadow: 0 8px 16px rgba(0,0,0,0.08); overflow: hidden; }
        .form-control:focus, .form-select:focus { border-color: #0A2540; box-shadow: 0 0 0 0.25rem rgba(10, 37, 64, 0.15); }
    </style>
</head>
<body class="bg-light">
    
    <nav class="navbar navbar-dark bg-navy mb-4 shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand fw-bold m-0" href="/tareas">📋 To-Do List</a>
            <a class="btn btn-orange text-white fw-bold shadow-sm px-3" href="/tareas/create">+ Nueva tarea</a>
        </div>
    </nav>
    
    <div class="container">
        @yield('content')
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>