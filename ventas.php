<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Ventas</title>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; }
        .container { width: 600px; margin: 50px auto; padding: 20px; background-color: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        label, input, select, button { display: block; width: 100%; }
        label { margin-bottom: 10px; }
        input, select { margin-bottom: 20px; padding: 10px; }
        button { padding: 10px; background-color: #4CAF50; color: white; border: none; margin-top: 10px; cursor: pointer; }
        button:hover { background-color: #45a049; }
    </style>
    <script>
    $(document).ready(function() {
        $("#producto").autocomplete({
            source: "buscar_productos.php",
            minLength: 1,
            select: function(event, ui) {
                $('#producto_id').val(ui.item.id);
                $('#precio').val(ui.item.precio);
                $('#stock').val(ui.item.stock);
                $('#cantidad').prop('max', ui.item.stock);
                $('#cantidad').val(1);
                $('#producto').val(ui.item.value); // Asegúrate de que el valor del producto se muestre en el campo
                return false;
            }
        }).autocomplete("instance")._renderItem = function(ul, item) {
            return $("<li>")
                .append("<div>" + item.label + "</div>")
                .appendTo(ul);
        };
    });
    </script>
</head>
<body>
<div class="container">
    <h1>Registrar Venta</h1>
    <form method="POST" action="procesar_venta.php">
        <label for="cliente_id">Cliente:</label>
        <select name="cliente_id" id="cliente_id" required>
            <?php
            include 'db.php';
            $stmt = $pdo->query("SELECT id, nombre FROM clientes");
            while ($row = $stmt->fetch()) {
                echo "<option value='" . $row['id'] . "'>" . $row['nombre'] . "</option>";
            }
            ?>
        </select>

        <label for="producto">Producto:</label>
        <input type="text" id="producto" name="producto" placeholder="Buscar producto..." autocomplete="off" required>
        <input type="hidden" id="producto_id" name="producto_id" required>
        <input type="number" id="precio" name="precio" placeholder="Precio" readonly>
        <input type="number" id="stock" name="stock" placeholder="Stock" readonly>
        <input type="number" id="cantidad" name="cantidad" placeholder="Cantidad" min="1" required>

        <button type="submit" name="submit">Registrar Venta</button>
    </form>
</div>
</body>
</html>

