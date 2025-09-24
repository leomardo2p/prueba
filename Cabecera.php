<?php
session_start();
if(isset($_SESSION['usuario'])!="Leonardo"){
    header("location:Iniciar_sesion.php");
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Styles.css">
    <title>To:Do List - Gestión Local</title>
</head>
<body>
    <nav class="navbar">
        <div class="contenedor-nav">
            <div class="logo">
                <span class="marca">To:Do</span>
                <span class="sublogo">Modo Local</span>
            </div>
            
            <div class="menu-nav">
                <a href="Index.php" class="nav-link active">
                    <svg class="icon" viewBox="0 0 24 24" width="20" height="20">
                        <path d="M12 2L2 12h3v8h6v-6h2v6h6v-8h3L12 2z"/>
                    </svg>
                    Inicio
                </a>
                
                <a href="Libreta.php" class="nav-link">
                    <svg class="icon" viewBox="0 0 24 24" width="20" height="20">
                        <path d="M17 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V7l-4-4zm-5 16c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3zm3-10H5V5h10v4z"/>
                    </svg>
                    Agregar Tarea
                </a>
                
                <a href="Cerrar_sesion.php" class="nav-link btn-salir">
                    <svg class="icon" viewBox="0 0 24 24" width="20" height="20">
                        <path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/>
                    </svg>
                    Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>

    <main class="contenedor-principal">
        <!-- Contenido principal aquí -->
    </main>
</body>
</html>