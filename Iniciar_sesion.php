<?php
session_start();
$error=0;
if($_POST){

    if(($_POST['usuario']=="Leonardo") && ($_POST['contrasena']=="12345")){
        $_SESSION['usuario']="Leonardo";
        header("location:Index.php");
    }else{
        $error=1;
    }

}
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Gestor de Tareas</title>
    <link rel="stylesheet" href="Styles.css">
</head>
<body>
    <div class="contenedor">
        <!-- Cabecera Simple -->
        <header class="cabecera">
            <h1>Gestor de Tareas</h1>
            <p>Organiza tus actividades diarias</p>
        </header>

        <!-- Mensaje de error -->
        <?php if($error==1): ?>
        <div class="notificacion error">
            <span class="cerrar">&times;</span>
            <?php
            $mensajes = [
                1 => 'Usuario o contraseña incorrectos',
            ];
            echo htmlspecialchars($mensajes[$error]);
            ?>
        </div>
        <?php endif; ?>

        <!-- Formulario de Login -->
        <main class="formulario-login">
            <form action="Iniciar_sesion.php" method="post">
                <div class="campo-formulario">
                    <label for="usuario">Usuario:</label>
                    <input 
                        type="text" 
                        id="usuario" 
                        name="usuario" 
                        required
                        placeholder="Nombre de usuario"
                    >
                </div>

                <div class="campo-formulario">
                    <label for="contrasena">Contraseña:</label>
                    <input 
                        type="password" 
                        id="contrasena" 
                        name="contrasena" 
                        required
                        placeholder="Ingresa tu contraseña"
                    >
                </div>

                <button type="submit" class="btn-login">Iniciar Sesión</button>

            </form>
        </main>
    </div>
</body>
</html>