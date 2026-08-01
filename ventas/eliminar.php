<?php
require_once __DIR__ . '/conexion.php';

// Verificar si recibimos un ID por la URL
if (isset($_GET['id'])) {
    // Escapar el dato por seguridad (convertirlo a entero)
    $id_venta = intval($_GET['id']);
    
    // Llamar al procedimiento almacenado pasando el ID
    $sql = "CALL sp_EliminarVenta($id_venta)";
    
    if ($conn->query($sql) === TRUE) {
        // Si se eliminó correctamente, te redirige de vuelta al inicio
        header("Location: index.php");
        exit();
    } else {
        echo "Error al eliminar la venta: " . $conn->error;
    }
} else {
    echo "No se proporcionó un ID de venta válido.";
}

$conn->close();
?>