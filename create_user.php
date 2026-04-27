<?php
include 'db.php'; // Asegúrate de que este archivo contiene la conexión a tu base de datos

$username = "admin"; // Cambia esto por el nombre de usuario que deseas
$password = "11"; // Cambia esto por la contraseña que deseas

// Hasheamos la contraseña
$passwordHashed = password_hash($password, PASSWORD_DEFAULT);

// Insertamos el usuario en la base de datos
$stmt = $pdo->prepare("INSERT INTO usuarios (username, password) VALUES (?, ?)");
$stmt->execute([$username, $passwordHashed]);

echo "Usuario creado con éxito";
?>
