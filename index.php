<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Página Principal</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            background-image: url('background.jpg'); /* Asegúrate de cambiar 'background.jpg' por la ruta real de tu imagen */
            background-size: cover;
            background-position: center;
        }
        .vertical-center {
            min-height: 100%;  /* Fallback for browsers do not support vh unit */
            min-height: 100vh; /* These two lines are counted as one :-)       */
            display: flex;
            align-items: center;
        }
    </style>
</head>
<body>

<div class="vertical-center">
    <div class="container text-center">
        <h1>Bienvenido al Sistema de Facturación</h1>
    </br>
        <div class="row justify-content-center">
            <div class="col-md-4">
                <a href="clientes.php" class="btn btn-info btn-block">Gestión de Clientes</a>
                <a href="productos.php" class="btn btn-info btn-block">Gestión de Productos</a>
                <a href="ventas.php" class="btn btn-info btn-block">Registro de Ventas</a>
                <a href="listado_productos.php" class="btn btn-info btn-block">Listado de Productos</a>
                <a href="ventas_list.php" class="btn btn-info btn-block">Listado de Ventas</a>
                <a href="logout.php" class="btn btn-danger btn-block">Cerrar Sesión</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>

