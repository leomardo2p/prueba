<?php
include ("Cabecera.php");
include ("Conexion.php");

$conex=new Database();
$conex->connect();
$sql="INSERT INTO `todo`.`tarea` (`idTarea`, `Titulo`, `Descrip`, `Fecha_limite`) VALUES ('NULL', 'Probando', 'Probando', '2025-04-21');";
$conex->ejecutar($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Styles.css">
    <title>Nueva Tarea - To:Do</title>
</head>
<body>

    <main class="contenedor-principal">
        <div class="formulario-tarea">
            <h2>📝 Nueva Tarea</h2>
            
            <form action="procesar_tarea.php" method="POST">
                <div class="grupo-formulario">
                    <label for="titulo">Título:</label>
                    <input 
                        type="text" 
                        id="titulo" 
                        name="titulo" 
                        required
                        placeholder="Ej: Revisar informe mensual"
                        maxlength="60"
                    >
                </div>

                <div class="grupo-formulario">
                    <label for="descripcion">Descripción:</label>
                    <textarea 
                        id="descripcion" 
                        name="descripcion" 
                        rows="4"
                        placeholder="Detalles de la tarea..."
                        maxlength="255"
                    ></textarea>
                </div>

                <div class="grupo-formulario">
                    <label for="fecha_limite">Fecha Límite:</label>
                    <input 
                        type="date" 
                        id="fecha_limite" 
                        name="fecha_limite" 
                        required
                        min="<?php echo date('Y-m-d'); ?>"
                    >
                </div>

                <div class="acciones-formulario">
                    <button type="submit" class="btn-guardar">Guardar Tarea</button>
                    <a href="Libreta.php" class="btn-cancelar">Cancelar</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>