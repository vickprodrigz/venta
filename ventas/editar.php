<?php
require_once __DIR__ . '/conexion.php';

$id_venta = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Si el usuario presiona el botón de guardar cambios
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id_venta']);
    $cliente = $_POST['cliente'];
    $producto = $_POST['producto'];
    $cantidad = intval($_POST['cantidad']);
    $precio = floatval($_POST['precio']);

    // AQUÍ LLAMAMOS A TU PROCEDIMIENTO sp_ActualizarVenta
    // Ajusta el orden o la cantidad de variables si tu SP lo requiere distinto
    $sql_update = "CALL sp_ActualizarVenta($id, '$cliente', '$producto', $cantidad, $precio)";
    
    if ($conn->query($sql_update) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Error al actualizar: " . $conn->error;
    }
}

// Obtener los datos actuales de la venta para llenar el formulario
// Cambia 'ventas' por el nombre real de tu tabla si es diferente
$sql_select = "SELECT * FROM ventas WHERE venta_id = $id_venta"; 
$resultado = $conn->query($sql_select);

if ($resultado && $resultado->num_rows > 0) {
    $venta = $resultado->fetch_assoc();
} else {
    die("Error: No se encontró la venta o el ID es inválido.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>Editar Venta</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .formulario-container { background-color: #fff; padding: 20px; max-width: 400px; margin: 0 auto; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"] { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .btn-submit { background-color: #ffc107; color: black; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-weight: bold; }
        .btn-submit:hover { background-color: #e0a800; }
        .btn-volver { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #007bff; }
    </style>
</head>
<body>

    <div class="formulario-container">
        <h2 style="text-align: center;">Modificar Venta #<?= $id_venta ?></h2>
        
        <?php if(isset($error)) echo "<p style='color: red; text-align: center;'>$error</p>"; ?>

        <form method="POST" action="">
            <!-- Input oculto para pasar el ID al momento de hacer el POST -->
            <input type="hidden" name="id_venta" value="<?= $venta['venta_id'] ?>">

            <div class="form-group">
                <label for="cliente">Nombre del Cliente:</label>
                <input type="text" id="cliente" name="cliente" value="<?= htmlspecialchars($venta['Nombre_Cliente'] ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label for="producto">Producto:</label>
                <input type="text" id="producto" name="producto" value="<?= htmlspecialchars($venta['Producto'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="cantidad">Cantidad:</label>
                <input type="number" id="cantidad" name="cantidad" min="1" value="<?= htmlspecialchars($venta['Cantidad'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="precio">Precio Unitario:</label>
                <input type="number" id="precio" name="precio" step="0.01" value="<?= htmlspecialchars($venta['Precio_Unitario'] ?? '') ?>" required>
            </div>

            <button type="submit" class="btn-submit">Actualizar Venta</button>
        </form>

        <a href="index.php" class="btn-volver">Cancelar y volver</a>
    </div>

</body>
</html>