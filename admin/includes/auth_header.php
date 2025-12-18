<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Estilos base para el panel de administración */
        body {
            background-color: #f8f9fa; /* Un gris muy claro, casi blanco */
            color: #212529; /* Texto negro */
        }
        
        /* Estilos para los iconos (rojo) */
        .fa, .fas, .far, .fal, .fad, .fab {
            color: #dc3545; /* Rojo de Bootstrap (danger) */
        }

        /* Estilos para el contenedor de login/registro */
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-card {
            width: 100%;
            max-width: 400px;
            padding: 2rem;
            border: none;
            border-radius: 0.5rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        /* Puedes añadir más estilos específicos aquí si es necesario */
    </style>
</head>
<body>
    <div class="container">

