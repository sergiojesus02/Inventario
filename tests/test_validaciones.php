<?php

require_once __DIR__ . '/../src/validaciones.php';

$casos = [
    // Pruebas para Nombre (usa 'validarNombreProducto')
    ["Nombre válido: Teclado", "Teclado", 'validarNombreProducto', true],
    ["Nombre vacío", "", 'validarNombreProducto', false],
    ["Nombre con espacios", "  ", 'validarNombreProducto', false],
    ["Nombre válido: Mouse", "Mouse", 'validarNombreProducto', true],

    // Pruebas para Cantidad (usa 'validarCantidadProducto')
    ["Cantidad válido: 10", 10, 'validarCantidadProducto', true],
    ["Cantidad invalida: 0", 0, 'validarCantidadProducto', false],
    ["Cantidad negativa: -1", -1, 'validarCantidadProducto', false],
    ["Cantidad minima permitida: 1", 1, 'validarCantidadProducto', true]
];

$correctas = 0;
$fallidas = 0;

foreach ($casos as [$description, $entrada, $funcion, $esperando]) {
    $obtenido = $funcion($entrada);

    if ($obtenido === $esperando) {
        echo " - $description\n";
        $correctas++;
    } else {
        echo "FAIL - $description\n";
        echo "Esperando: " . var_export($esperando, true) . "\n";
        echo "Obtenido: " . var_export($obtenido, true) . "\n";
        $fallidas++;
    }
}

echo "\n--- RESUMEN ---\n";
echo "Total: " . count($casos) . "\n";
echo "Correctas: $correctas\n";
echo "Fallidas: $fallidas\n";

exit($fallidas > 0 ? 1 : 0);    