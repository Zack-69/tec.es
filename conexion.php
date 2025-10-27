<?php
// conexion.php
$host = "localhost";       // Servidor (en la mayoría de hostings es 'localhost')
$usuario = "root";         // Usuario de MySQL
$clave = "";               // Contraseña de MySQL (déjala vacía si usas XAMPP o Laragon)
$bd = "tienda_electro";    // Nombre de tu base de datos

try {
    $pdo = new PDO("mysql:host=$host;dbname=$bd;charset=utf8mb4", $usuario, $clave);
    // Configuraciones para modo seguro y errores visibles en desarrollo
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die(" Error de conexión: " . $e->getMessage());
}
?>
