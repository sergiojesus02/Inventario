<?php
function validarNombre($nombre) {
    $nombre = trim($nombre);

    // Contar solamente letras, incluyendo acentos y ñ
    preg_match_all('/\p{L}/u', $nombre, $coincidencias);

    return count($coincidencias[0]) >= 3
        && mb_strlen($nombre, 'UTF-8') <= 50;
}

// Función para validar la cantidad
function validarCantidad($cantidad) {
    $numero = filter_var($cantidad, FILTER_VALIDATE_INT);

    return $numero !== false
        && $numero > 1
        && $numero <= 999;
}