<?php
session_start();

include 'conexion.php';
$sql = "SELECT id_proyecto, nombre, descripcion FROM PROYECTO";
$resultado = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito de donaciones</title>
    <link rel="stylesheet" href="estilos.css"> 
</head>
<body>
    <h2>Seleccione una campaña para donar</h2>

    <?php 
    
    if ($resultado && $resultado->num_rows > 0):
    
        while($proyecto = $resultado->fetch_assoc()): 
    ?>
        <p>
            <strong><?php echo $proyecto['nombre']; ?></strong><br>
            <?php echo $proyecto['descripcion']; ?><br>
            
            <form action="agregar.php" method="post">
                <input type="hidden" name="id" value="<?php echo $proyecto['id_proyecto']; ?>">
                
                <label>Monto a donar ($):</label>
                <input type="number" name="monto" min="1" required>
                <button type="submit">Agregar al carrito</button>
            </form>
        </p>
    <?php 
        endwhile; 
    else:
        echo "<p>No hay proyectos disponibles para donar en este momento.</p>";
    endif;
    
        $conn->close();
    ?>

    <br>
    <a href="carrito.php">Ver mi carrito de donaciones</a>
</body>
</html>