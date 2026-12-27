<?php

require_once __DIR__ . '/../app/Controllers/EncuestaController.php';

$controlador = new EncuestaController();

$datos = [];
$errores = [];

// Mostrar listado de reseñas
if (isset($_GET['vista']) && $_GET['vista'] === 'resenas') {
    $controlador->listar();
    exit;
}

// Comprobar si el registro fue exitoso
$registroExitoso = isset($_GET['registro'])
    && $_GET['registro'] === 'exitoso';

// Procesar el envío del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $resultado = $controlador->registrar($_POST);

    if ($resultado['exito']) {
        header('Location: index.php?registro=exitoso');
        exit;
    }

    $datos = $resultado['datos'];
    $errores = $resultado['errores'];
}

// Mostrar formulario
require_once __DIR__ . '/../app/Views/encuesta/formulario.php';
