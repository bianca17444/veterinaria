<?php

$nombre   = "toto";
$especie  = "perro";
$edad     = 8;
$peso     = 8.5;
$vacunado = true;
$duenio   = "Gaston Belabarba";

// Ver tipo y valor
var_dump($nombre);
var_dump($especie);
var_dump($edad);
var_dump($peso);
var_dump($vacunado);
var_dump($duenio);

// Cálculos
$edad_meses = $edad * 12;
$peso_gramos = $peso * 1000;

$etapa = ($edad >= 7) ? "Senior" : "Adulto joven";

echo "<h2>=== FICHA DE MASCOTA ===</h2>";
echo "<p>Paciente: $nombre ($especie)</p>";
echo "<p>Dueño: $duenio</p>";
echo "<p>Edad: $edad años ($edad_meses meses) — $etapa</p>";
echo "<p>Peso: $peso kg ($peso_gramos gramos)</p>";
echo "<p>Vacunado: " . ($vacunado ? "Sí" : "No") . "</p>";

// EXTRA
$ultima_visita = '2024-11-15';
$dias = (time() - strtotime($ultima_visita)) / 86400;
echo "<p>Días desde última visita: " . floor($dias) . "</p>";

?>