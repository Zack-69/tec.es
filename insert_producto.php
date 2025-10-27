<?php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio = (float) $_POST['precio'];
    $stock = (int) $_POST['stock'];
    $categoria = (int) $_POST['categoria_id'];

    $stmt = $pdo->prepare("INSERT INTO productos (nombre, descripcion, precio, stock, categoria_id)
                           VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nombre, $descripcion, $precio, $stock, $categoria]);

    echo " Producto agregado correctamente.";
}
?>

<form method="POST">
  <input type="text" name="nombre" placeholder="Nombre del producto" required><br>
  <textarea name="descripcion" placeholder="Descripción"></textarea><br>
  <input type="number" name="precio" placeholder="Precio" step="0.01" required><br>
  <input type="number" name="stock" placeholder="Stock" required><br>
  <input type="number" name="categoria_id" placeholder="ID categoría"><br>
  <button type="submit">Guardar</button>
</form>
