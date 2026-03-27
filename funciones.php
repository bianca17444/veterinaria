<?php

function obtenerFactorEspecie(string $especie): float {
    return match($especie) {
        "perro" => 1.0,
        "gato" => 1.1,
        "conejo", "hamster" => 1.2,
        "reptil", "ave" => 1.35,
        default => 1.15
    };
}

function obtenerDescuentoEdad(int $edad): float {
    if ($edad < 1) return 0.15;
    elseif ($edad <= 8) return 0;
    else return 0.10;
}

function calcularPrecio(int $precioBase, string $especie, int $edad): float {
    $factor = obtenerFactorEspecie($especie);
    $descuento = obtenerDescuentoEdad($edad);
    return round($precioBase * $factor * (1 - $descuento), 2);
}

function generarFicha(string $nombre, string $especie, int $edad, float $peso, bool $vacunado): string {
    $vacuna = $vacunado ? "Sí" : "No";

    return "
    <table border='1'>
        <tr><th>Nombre</th><td>$nombre</td></tr>
        <tr><th>Especie</th><td>$especie</td></tr>
        <tr><th>Edad</th><td>$edad años</td></tr>
        <tr><th>Peso</th><td>$peso kg</td></tr>
        <tr><th>Vacunado</th><td>$vacuna</td></tr>
    </table>
    ";
}

// PRUEBAS
echo calcularPrecio(3500, "gato", 2);
echo "<br>";
echo calcularPrecio(3500, "reptil", 10);
echo "<br>";

echo generarFicha("Mishi", "gato", 2, 4.2, true);

// EXTRA
function generarPresupuesto(string $nombre, string $especie, int $edad, array $servicios): float {
    $total = 0;
    foreach ($servicios as $precio) {
        $total += calcularPrecio($precio, $especie, $edad);
    }
    return $total;
}

?>