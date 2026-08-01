<?php
// Usar la ruta absoluta al directorio actual para asegurar la inclusión
require_once __DIR__ . '/conexion.php';

// Ejecutar la llamada al procedimiento almacenado
$sql = "CALL sp_HistorialVentas()";
$result = $conn->query($sql);

if (!$result) {
    die("Error al ejecutar el procedimiento: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>Historial de Ventas (MySQLi)</title>
    <style>
        table { width: 80%; border-collapse: collapse; margin: 20px auto; font-family: Arial, sans-serif; }
        th, td { border: 1px solid #dddddd; text-align: left; padding: 8px; }
        th { background-color: #f4f4f4; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        
        /* Estilos para los botones */
        .btn { padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 14px; display: inline-block; }
        .btn-crear { background-color: #28a745; color: white; font-weight: bold; }
        .btn-crear:hover { background-color: #218838; }
        .btn-editar { background-color: #ffc107; color: black; margin-right: 5px; }
        .btn-editar:hover { background-color: #e0a800; }
        .btn-eliminar { background-color: #dc3545; color: white; }
        .btn-eliminar:hover { background-color: #c82333; }
        
        /* Contenedor para alinear el botón de crear a la derecha de la tabla */
        .contenedor-acciones { width: 80%; margin: 0 auto; text-align: right; margin-bottom: 10px; }
    </style>
</head>
<body>

    <h2 style="text-align: center;">Reporte General de Ventas (Vía Stored Procedure con MySQLi)</h2>

    <!-- Contenedor del botón Crear -->
    <div class="contenedor-acciones">
        <a href="crear.php" class="btn btn-crear">+ Crear Nueva Venta</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID Venta</th>
                <th>Cliente</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Total a Pagar</th>
                <th>Fecha</th>
                <th>Acciones</th> <!-- Nueva columna añadida -->
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($venta = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($venta['venta_id']) ?></td>
                        <td><?= htmlspecialchars($venta['Nombre_Cliente']) ?></td>
                        <td><?= htmlspecialchars($venta['Producto']) ?></td>
                        <td><?= htmlspecialchars($venta['Cantidad']) ?></td>
                        <td>$<?= htmlspecialchars(number_format($venta['Precio_Unitario'], 2)) ?></td>
                        <td>$<?= htmlspecialchars(number_format($venta['Total_Pagar'], 2)) ?></td>
                        <td><?= htmlspecialchars($venta['Fecha']) ?></td>
                        
                        <!-- Celda de botones de Acción -->
                        <td>
                            <a href="editar.php?id=<?= $venta['venta_id'] ?>" class="btn btn-editar">Editar</a>
                            <a href="eliminar.php?id=<?= $venta['venta_id'] ?>" class="btn btn-eliminar" onclick="return confirm('¿Seguro que deseas eliminar esta venta?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <!-- Se cambió el colspan a 8 para cubrir la nueva columna de acciones -->
                    <td colspan="8" style="text-align: center;">No se encontraron registros de ventas.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>

<?php
// Buena práctica: liberar la memoria del resultado y cerrar la conexión al terminar
$result->free();
$conn->close();
?>