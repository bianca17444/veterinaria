<?php
require_once "funciones.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: turno.html");
    exit;
}

// Sanitizar
$nombre = htmlspecialchars(trim($_POST["nombre_mascota"]));
$especie = htmlspecialchars(trim($_POST["especie"]));
$edad = (int)$_POST["edad"];
$peso = (float)$_POST["peso"];
$duenio = htmlspecialchars(trim($_POST["duenio"]));
$email = htmlspecialchars(trim($_POST["email"]));
$servicio = (int)$_POST["servicio"];

$errores = [];

// Validaciones
if (empty($nombre) || empty($duenio) || empty($email)) {
    $errores[] = "Campos obligatorios vacíos";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "Email inválido";
}

if ($edad < 0 || $edad > 30) {
    $errores[] = "Edad inválida";
}

if ($peso <= 0) {
    $errores[] = "Peso inválido";
}

// Mostrar errores
if ($errores) {
    echo "<ul style='color:red'>";
    foreach ($errores as $e) {
        echo "<li>$e</li>";
    }
    echo "</ul>";
} else {

    $precio = calcularPrecio($servicio, $especie, $edad);

    echo "<h2>=== TURNO CONFIRMADO ===</h2>";
    echo "<p>Mascota: $nombre ($especie, $edad años, $peso kg)</p>";
    echo "<p>Dueño: $duenio — $email</p>";
    echo "<p>Precio estimado: $" . number_format($precio, 2, ',', '.') . "</p>";
    echo "<p>Nos contactaremos para confirmar el horario.</p>";
}

?>