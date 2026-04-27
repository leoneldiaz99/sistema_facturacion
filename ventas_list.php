<?php
include 'db.php';
$stmt = $pdo->query("SELECT ventas.id, clientes.nombre as cliente_nombre, ventas.fecha FROM ventas JOIN clientes ON ventas.cliente_id = clientes.id");
$ventas = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Ventas</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <h1>Listado de Ventas</h1>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ventas as $venta): ?>
            <tr>
                <td><?php echo $venta['id']; ?></td>
                <td><?php echo $venta['cliente_nombre']; ?></td>
                <td><?php echo $venta['fecha']; ?></td>
                <td>
                    <a href="imprimir_factura.php?id=<?php echo $venta['id']; ?>" class="btn btn-primary">Ver Factura</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
