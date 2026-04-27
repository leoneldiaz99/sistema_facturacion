<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cliente_id = $_POST['cliente_id'];
    $producto_id = $_POST['producto_id'];
    $cantidad = $_POST['cantidad'];

    if ($cantidad > 0 && $cliente_id && $producto_id) {
        $pdo->beginTransaction();
        try {
            // Insertar la venta en la tabla 'ventas'
            $stmt = $pdo->prepare("INSERT INTO ventas (cliente_id, fecha) VALUES (?, NOW())");
            $stmt->execute([$cliente_id]);
            $venta_id = $pdo->lastInsertId();

            // Insertar los detalles de la venta en la tabla 'detalle_ventas'
            $stmt = $pdo->prepare("INSERT INTO detalle_ventas (venta_id, producto_id, cantidad, precio_unitario) VALUES (?, ?, ?, (SELECT precio FROM productos WHERE id = ?))");
            $stmt->execute([$venta_id, $producto_id, $cantidad, $producto_id]);

            // Actualizar el stock del producto vendido
            $stmt = $pdo->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
            $stmt->execute([$cantidad, $producto_id]);

            $pdo->commit();
            echo "Venta registrada exitosamente. Venta ID: $venta_id";
        } catch (Exception $e) {
            $pdo->rollBack();
            echo "Error al registrar la venta: " . $e->getMessage();
        }
    } else {
        echo "Por favor complete todos los campos correctamente.";
    }
} else {
    echo "Solicitud inválida.";
}
?>
