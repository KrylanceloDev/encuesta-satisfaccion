<?php

require_once __DIR__ . '/../Models/Encuesta.php';

class EncuestaController
{
    private Encuesta $modelo;

    public function __construct()
    {
        $this->modelo = new Encuesta();
    }

    public function registrar(array $datos): array
    {
        $errores = [];

        // Recuperar y limpiar los datos recibidos
        $nombre = is_string($datos['nombre'] ?? null)
            ? trim($datos['nombre'])
            : '';

        $correo = is_string($datos['correo'] ?? null)
            ? trim($datos['correo'])
            : '';

        $comentarios = is_string($datos['comentarios'] ?? null)
            ? trim($datos['comentarios'])
            : '';

        $calificacion = $datos['calificacion'] ?? null;

        if (
            !is_string($calificacion) && !is_int($calificacion)
        ) {
            $errores['calificacion'] = 'Selecciona una calificación entre 1 y 5.';
        } elseif (
            filter_var($calificacion, FILTER_VALIDATE_INT) === false ||
            (int) $calificacion < 1 ||
            (int) $calificacion > 5
        ) {
             $errores['calificacion'] = 'Selecciona una calificación entre 1 y 5.';
        }

        // Validar nombre
        if ($nombre === '') {
            $errores['nombre'] = 'El nombre es obligatorio.';
        } elseif (mb_strlen($nombre) > 255) {
            $errores['nombre'] = 'El nombre no puede superar los 255 caracteres.';
        } elseif (!preg_match("/^[\p{L}\p{M}]+(?:[ .'-][\p{L}\p{M}]+)*\.?$/u", $nombre)) {
            $errores['nombre'] = 'El nombre solo puede contener letras, espacios, puntos, guiones y apóstrofes.';
        }

        // Validar correo
        if ($correo === '') {
            $errores['correo'] = 'El correo electrónico es obligatorio.';

        } elseif (mb_strlen($correo) > 255) {
            $errores['correo'] = 'El correo no puede superar los 255 caracteres.';

        } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $errores['correo'] = 'Ingresa un correo electrónico válido.';

        } else {
            $dominio = substr(strrchr($correo, '@'), 1);

            if (
                !checkdnsrr($dominio, 'MX') &&
                !checkdnsrr($dominio, 'A') &&
                !checkdnsrr($dominio, 'AAAA')
            ) {
                $errores['correo'] = 'El dominio del correo electrónico no existe.';

            } elseif ($this->modelo->existeCorreo($correo)) {
                $errores['correo'] = 'Este correo electrónico ya está registrado.';
            }
        }

        // Validar calificación
        if (
            filter_var($calificacion, FILTER_VALIDATE_INT) === false ||
            (int) $calificacion < 1 ||
            (int) $calificacion > 5
        ) {
            $errores['calificacion'] = 'Selecciona una calificación entre 1 y 5.';
        }

        // Validar comentarios
        if (mb_strlen($comentarios) > 500) {
            $errores['comentarios'] = 'Los comentarios no pueden superar los 500 caracteres.';
        }

        // Conservar los datos ingresados
        $datosAnteriores = [
            'nombre' => $nombre,
            'correo' => $correo,
            'calificacion' => $calificacion,
            'comentarios' => $comentarios
        ];

        // Detener el registro si existen errores
        if (!empty($errores)) {
            return [
                'exito' => false,
                'errores' => $errores,
                'datos' => $datosAnteriores
            ];
        }

        // Guardar la reseña
        try {
            $guardado = $this->modelo->guardar(
                $nombre,
                $correo,
                (int) $calificacion,
                $comentarios !== '' ? $comentarios : null
            );

            return [
                'exito' => $guardado,
                'errores' => $guardado
                    ? []
                    : ['general' => 'No fue posible registrar la opinión.'],
                'datos' => $datosAnteriores
            ];

        } catch (PDOException $e) {
            return [
                'exito' => false,
                'errores' => [
                    'general' => 'Ocurrió un error al guardar la opinión. Inténtalo nuevamente.'
                ],
                'datos' => $datosAnteriores
            ];
        }
    }

    // Mostrar el listado de reseñas
    public function listar(): void
    {
        $encuestas = $this->modelo->obtenerTodas();

        require_once __DIR__ . '/../Views/resenas/listado.php';
    }

}
