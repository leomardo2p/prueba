<?php
include ("Cabecera.php");

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestor de Tareas</title>
    <link rel="stylesheet" href="Styles.css">
</head>
<body>
    <div class="contenedor">
        <!-- Cabecera Simple -->
        <header class="cabecera">
            <h1>Bienvenido, <?php echo $_SESSION['usuario']; ?></h1>
        </header>

        <!-- Lista de Tareas Pendientes -->
        <main class="lista-tareas">
            <h2>Tareas Pendientes</h2>
            
            <!-- Aquí iría el bucle PHP para las tareas -->
            <?php // foreach($tareas as $tarea): ?>
                <div class="tarea">
                    <div class="tarea-info">
                        <h3>Título de la tarea</h3>
                        <p>Descripción breve de la tarea pendiente</p>
                        <span class="fecha">Fecha límite: 2023-12-31</span>
                    </div>
                    <div class="acciones">
                        <button class="btn-completar">✓</button>
                        <button class="btn-eliminar">×</button>
                    </div>
                </div>
            <?php // endforeach; ?>
            
            <!-- Mensaje si no hay tareas -->
            <div class="sin-tareas">
                <p>¡No tienes tareas pendientes! 🎉</p>
            </div>
        </main>
    </div>
</body>
</html>
