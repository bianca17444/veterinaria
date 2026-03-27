<?php

$nombre = "fiona";
$especie = "perro";
$edad = 8;

$servicios = [
    "consulta" => 3500,
    "vacuna" => 5000,
    "cirugia" => 25000,
    "internacion" => 8000,
    "peluqueria" => 4000,
];

// Factor especie
$factor = match($especie) {
    "perro" => 1.0,
    "gato" => 1.1,
    "conejo", "hamster" => 1.2,
    "reptil", "ave" => 1.35,
    default => 1.15
};

// Descuento edad
if ($edad < 1) {
    $descuento = 0.15;
} elseif ($edad <= 8) {
    $descuento = 0;
} else {
    $descuento = 0.10;
}

echo "<h2>=== TABLA DE PRECIOS PARA $nombre ===</h2>";

foreach ($servicios as $servicio => $precio) {
    $final = $precio * $factor * (1 - $descuento);
    echo "<p>$servicio: $" . number_format($final, 2, ',', '.') . "</p>";
}

echo "<p>Factor especie: x$factor | Descuento: " . ($descuento * 100) . "%</p>";

// EXTRA
echo "<h3>Internación por días</h3>";
for ($i = 1; $i <= 7; $i++) {
    $total = $servicios["internacion"] * $i * $factor * (1 - $descuento);
    echo "<p>$i días: $" . number_format($total, 2, ',', '.') . "</p>";
}

?>