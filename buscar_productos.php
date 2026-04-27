<?php
include 'db.php';
$search = $_GET['term']; // Término de búsqueda enviado por el autocompletado
$stmt = $pdo->prepare("SELECT id, nombre, precio, stock FROM productos WHERE nombre LIKE ?");
$stmt->execute(["%$search%"]);
$resultados = [];
while ($row = $stmt->fetch()) {
    $resultados[] = [
        'label' => $row['nombre'] . " - $" . $row['precio'] . " - Stock: " . $row['stock'],
        'value' => $row['nombre'],
        'id' => $row['id'],
        'precio' => $row['precio'],
        'stock' => $row['stock']
    ];
}
echo json_encode($resultados);
?>

