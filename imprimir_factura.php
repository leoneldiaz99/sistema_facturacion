<?php
// Activar reporte de errores
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

// Verificar que se haya proporcionado un ID de venta
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die('Error: El ID de la venta no está especificado.');
}

$venta_id = $_GET['id'];

// Obtener los detalles de la venta y el cliente
$stmt = $pdo->prepare("SELECT ventas.*, clientes.nombre as cliente_nombre, clientes.apellido as cliente_apellido FROM ventas JOIN clientes ON ventas.cliente_id = clientes.id WHERE ventas.id = ?");
$stmt->execute([$venta_id]);
$venta = $stmt->fetch();

if (!$venta) {
    die('Error: Venta no encontrada.');
}

// Obtener los productos vendidos en esta venta
$stmt = $pdo->prepare("SELECT productos.nombre, detalle_ventas.cantidad, detalle_ventas.precio_unitario FROM detalle_ventas JOIN productos ON detalle_ventas.producto_id = productos.id WHERE detalle_ventas.venta_id = ?");
$stmt->execute([$venta_id]);
$productos = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Imprimir Factura</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Factura #<?php echo htmlspecialchars($venta['id']); ?></h1>
    <p>
        Fecha: <?php echo htmlspecialchars($venta['fecha']); ?><br>
        Cliente: <?php echo htmlspecialchars($venta['cliente_nombre'] . " " . $venta['cliente_apellido']); ?>
    </p>

    <table class="table">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $producto): ?>
            <tr>
                <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                <td><?php echo htmlspecialchars($producto['cantidad']); ?></td>
                <td><?php echo htmlspecialchars(number_format($producto['precio_unitario'], 2)); ?></td>
                <td><?php echo htmlspecialchars(number_format($producto['cantidad'] * $producto['precio_unitario'], 2)); ?></td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="3" style="text-align: right;"><strong>Total:</strong></td>
                <td><?php echo htmlspecialchars(number_format(array_reduce($productos, function($carry, $item) {
                    return $carry + ($item['cantidad'] * $item['precio_unitario']);
                }, 0), 2)); ?></td>
            </tr>
        </tbody>
    </table>
    <button class="btn btn-primary no-print" onclick="window.print()">Imprimir Factura</button>
</div>
</body>
</html>
