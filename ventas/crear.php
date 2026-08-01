<?php
require_once __DIR__ . '/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibir los datos del formulario
    $cliente = $_POST['cliente'];
    $producto = $_POST['producto'];
    $cantidad = $_POST['cantidad'];
    $precio = $_POST['precio'];

    // AQUÍ ES DONDE LLAMAMOS A TU PROCEDIMIENTO
    // Nota: Dejé las variables preparadas, pero la llamada exacta dependerá 
    // de cómo configuraste el SP en phpMyAdmin.
    
    $sql = "CALL sp_CrearVentas('$cliente', '$producto', $cantidad, $precio)";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Error al crear la venta: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>Crear Nueva Venta</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .formulario-container { background-color: #fff; padding: 20px; max-width: 400px; margin: 0 auto; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"] { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .btn-submit { background-color: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
        .btn-submit:hover { background-color: #218838; }
        .btn-volver { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #007bff; }
    </style>
</head>
<body>

    <div class="formulario-container">
        <h2 style="text-align: center;">Registrar Nueva Venta</h2>
        
        <?php if(isset($error)) echo "<p style='color: red; text-align: center;'>$error</p>"; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="cliente">Nombre del Cliente:</label>
                <input type="text" id="cliente" name="cliente" required>
            </div>
            
            <div class="form-group">
                <label for="producto">Producto:</label>
                <input type="text" id="producto" name="producto" required>
            </div>

            <div class="form-group">
                <label for="cantidad">Cantidad:</label>
                <input type="number" id="cantidad" name="cantidad" min="1" required>
            </div>

            <div class="form-group">
                <label for="precio">Precio Unitario:</label>
                <input type="number" id="precio" name="precio" step="0.01" required>
            </div>

            <button type="submit" class="btn-submit">Guardar Venta</button>
        </form>

        <a href="index.php" class="btn-volver">Volver al historial</a>
    </div>

</body>
</html>