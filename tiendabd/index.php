<?php
require "conexion.php";

// Insertar datos
if (!empty($_POST)) {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $stock  = $_POST['stock'];

    $sql = "INSERT INTO productos (nombre, precio, stock) 
            VALUES ('$nombre', '$precio', '$stock')";
    $conexion->query($sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Gestión de Productos</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f7;
            padding: 20px;
            color: #333;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
        }

        .contenedor {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }

        form input {
            width: 95%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #bbb;
            border-radius: 5px;
        }

        button {
            background: #3498db;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #2980b9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #3498db;
            color: white;
        }

        a {
            color: #e74c3c;
            font-weight: bold;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

    </style>

</head>
<body>

<div class="contenedor">

    <h2>Cargar nuevo producto</h2>

    <form method="POST">
        <input type="text" name="nombre" placeholder="Nombre del producto" required>
        <input type="number" step="0.01" name="precio" placeholder="Precio" required>
        <input type="number" name="stock" placeholder="Stock disponible" required>
        <button type="submit">Guardar</button>
    </form>

    <h2>Listado de productos</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Producto</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Eliminar</th>
        </tr>

        <?php
        $sql = "SELECT * FROM productos";
        $resultado = $conexion->query($sql);

        while ($fila = $resultado->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$fila['id']."</td>";
            echo "<td>".$fila['nombre']."</td>";
            echo "<td>$".$fila['precio']."</td>";
            echo "<td>".$fila['stock']."</td>";
            echo "<td><a href='eliminar.php?id=".$fila['id']."'>X</a></td>";
            echo "</tr>";
        }
        ?>
    </table>

</div>

</body>
</html>
