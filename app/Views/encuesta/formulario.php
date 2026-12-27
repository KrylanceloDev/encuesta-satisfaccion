<?php
$datos = $datos ?? [];
$errores = $errores ?? [];
$registroExitoso = $registroExitoso ?? false;

$nombre = $datos['nombre'] ?? '';
$correo = $datos['correo'] ?? '';
$calificacion = isset($datos['calificacion'])
    ? (int) $datos['calificacion']
    : 5;
$comentarios = $datos['comentarios'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encuesta de satisfacción</title>
    <link rel="stylesheet" href="/encuesta_satisfaccion/public/css/estilos.css">
</head>
<body>

<?php if ($registroExitoso): ?>
    <div class="modal-fondo" id="modalExito">
        <div class="modal-contenido" role="dialog"
             aria-modal="true" aria-labelledby="tituloModal">

            <div class="modal-icono">✓</div>

            <h2 id="tituloModal">¡Gracias por tu opinión!</h2>

            <p>
                Tu encuesta se ha registrado correctamente.
                Agradecemos que compartas tu experiencia.
            </p>

            <button type="button" class="boton"
                    id="cerrarModal">
                Continuar
            </button>

        </div>
    </div>
<?php endif; ?>

    <main class="contenedor">
        <header class="encabezado">
            <div class="logo">✦</div>
            <h1>Tu opinión nos importa</h1>
            <p>Cuéntanos cómo fue tu experiencia con nuestro servicio.</p>
        </header>
 
        <nav class="navegacion">
            <a href="index.php?vista=resenas">
            Ver opiniones registradas
            </a>
        </nav>

        <form action="index.php" method="POST" class="formulario">

            <div class="grupo">
                <label for="nombre">Nombre</label>
                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    minlength="1"
                    maxlength="255"
                    pattern="[\p{L}\p{M}]+(?:[ .'-][\p{L}\p{M}]+)*\.?"
                    title="Ingresa un nombre válido. Se permiten letras, espacios, puntos, guiones y apóstrofes."
                    value="<?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Escribe tu nombre"
                    required
                >
                <?php if (isset($errores['nombre'])): ?>
                    <span class="error">
                        <?= htmlspecialchars($errores['nombre'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="grupo">
                <label for="correo">Correo electrónico</label>
                <input
                    type="email"
                    id="correo"
                    name="correo"
                    maxlength="255"
                    value="<?= htmlspecialchars($correo, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="correo@ejemplo.com"
                    required
                >
                <?php if (isset($errores['correo'])): ?>
                    <span class="error">
                        <?= htmlspecialchars($errores['correo'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                <?php endif; ?>
            </div>

            <fieldset class="grupo">
                <legend>¿Cómo calificas nuestro servicio?</legend>

                <div class="estrellas" role="radiogroup" aria-label="Calificación">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <input
                            type="radio"
                            id="estrella<?= $i ?>"
                            name="calificacion"
                            value="<?= $i ?>"
                            <?= $calificacion === $i ? 'checked' : '' ?>
                            required
                        >
                        <label for="estrella<?= $i ?>" aria-label="<?= $i ?> estrellas">★</label>
                    <?php endfor; ?>
                </div>

                <?php if (isset($errores['calificacion'])): ?>
                    <span class="error">
                        <?= htmlspecialchars($errores['calificacion'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                <?php endif; ?>
            </fieldset>

            <div class="grupo">
                <label for="comentarios">Comentarios (opcional)</label>
                <textarea
                    id="comentarios"
                    name="comentarios"
                    maxlength="500"
                    placeholder="Comparte tu experiencia..."
                ><?= htmlspecialchars($comentarios, ENT_QUOTES, 'UTF-8') ?></textarea>

                <div class="contador">
                    <span id="contador"><?= mb_strlen($comentarios) ?></span>/500 caracteres
                </div>

                <?php if (isset($errores['comentarios'])): ?>
                    <span class="error">
                        <?= htmlspecialchars($errores['comentarios'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                <?php endif; ?>
            </div>

            <?php if (isset($errores['general'])): ?>
                <p class="error"><?= htmlspecialchars($errores['general'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <button type="submit" class="boton">
                Enviar opinión
            </button>

        </form>

        <footer>
            Tu experiencia nos ayuda a mejorar.
        </footer>
    </main>

    <script src="/encuesta_satisfaccion/public/js/formulario.js"></script>
</body>
</html>
