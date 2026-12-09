<?php

$idSolicitud = bin2hex(random_bytes(8));
$inicioSolicitud = microtime(true);

function registrarEtapa(string $id, string $etapa, float $inicio): void
{
    $tiempoms = round((microtime(true) - $inicio) * 1000, 2);
    $mensaje = date('c')
        . " | solicitud=$id"
        . " | etapa=$etapa"
        . " | transcurrido_ms=$tiempoms"
        . PHP_EOL;

    error_log($mensaje, 3, __DIR__ . '/eventos.log/eventos.log');
}

function registrarEvento(string $id, string $nivel, string $detalle): void
{
    $mensaje = date('c')
        . " | $nivel | solicitud=$id | $detalle"
        . PHP_EOL;

    error_log($mensaje, 3, __DIR__ . '/eventos.log/eventos.log');
}

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/src/Validaciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

registrarEtapa($idSolicitud, 'recepcion', $inicioSolicitud);

// Obtener los datos del formulario
$nombre = $_POST['nombre'] ?? '';
$cantidad = $_POST['cantidad'] ?? '';

// Comprobar que los datos tengan el tipo esperado
if (!is_string($nombre) || !is_string($cantidad)) {
    registrarEvento($idSolicitud, 'WARNING', 'Registro rechazado: datos incompletos o de tipo invalido');
    header('Location: index.php?estado=incompleto');
    exit;
}

// Eliminar espacios innecesarios
$nombre = trim($nombre);
$cantidad = trim($cantidad);

// Verificar campos vacíos
if ($nombre === '' || $cantidad === '') {
    registrarEvento($idSolicitud, 'WARNING', 'Registro rechazado: campos vacios');
    header('Location: index.php?estado=incompleto');
    exit;
}

// Validar el nombre del producto
if (!validarNombreProducto($nombre)) {
    registrarEvento($idSolicitud, 'WARNING', 'Registro rechazado: nombre invalido');
    header('Location: index.php?estado=nombre_invalido');
    exit;
}

// Validar la cantidad
if (!validarCantidadProducto($cantidad)) {
    registrarEvento($idSolicitud, 'WARNING', 'Registro rechazado: cantidad invalida');
    header('Location: index.php?estado=cantidad_invalida');
    exit;
}

registrarEtapa($idSolicitud, 'validacion_correcta', $inicioSolicitud);

// Guardar en la base de datos
registrarEtapa($idSolicitud, 'inicio_insercion', $inicioSolicitud);

$sentencia = $conexion->prepare(
    'INSERT INTO productos (nombre, cantidad)
     VALUES (:nombre, :cantidad)'
);

$sentencia->execute([
    'nombre' => $nombre,
    'cantidad' => (int) $cantidad
]);

registrarEtapa($idSolicitud, 'fin_insercion', $inicioSolicitud);
registrarEvento($idSolicitud, 'INFO', 'Producto registrado correctamente');

// Regresar al formulario
registrarEtapa($idSolicitud, 'envio_redireccion', $inicioSolicitud);
header('Location: index.php?estado=guardado');
exit;