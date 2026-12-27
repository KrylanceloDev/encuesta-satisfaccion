<?php
$encuestas = $encuestas ?? [];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Opiniones de usuarios</title>
    <link rel="stylesheet" href="/encuesta_satisfaccion/public/css/estilos.css">
</head>
<body>

    <main class="contenedor listado-contenedor">

        <header class="encabezado">
            <div class="logo">✦</div>
            <h1>Opiniones de nuestros usuarios</h1>
            <p>Conoce las experiencias que han compartido con nosotros.</p>
        </header>
         
        <nav class="navegacion">
            <a href="index.php">
             Registrar nueva opinión
            </a>
        </nav>

        <div class="resumen-resenas">
            <h2>Reseñas registradas</h2>
            <span>
                <?= count($encuestas) ?>
                <?= count($encuestas) === 1 ? 'opinión' : 'opiniones' ?>
            </span>
        </div>

        <?php if (empty($encuestas)): ?>

            <div class="sin-resenas">
                <p>Aún no hay opiniones registradas.</p>
            </div>

        <?php else: ?>

            <section class="lista-resenas">

                <?php foreach ($encuestas as $encuesta): ?>

                    <article class="tarjeta-resena">

                        <div class="resena-superior">
                            <div>
                                <h3>
                                    <?= htmlspecialchars($encuesta['nombre'], ENT_QUOTES, 'UTF-8') ?>
                                </h3>

                                <p class="resena-correo">
                                    <?= htmlspecialchars($encuesta['correo'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>

                            <span class="resena-fecha">
                                <?php
                                $fecha = new DateTime($encuesta['fecha_registro']);
                                echo $fecha->format('d/m/Y - h:i a');
                                ?>
                            </span>
                        </div>

                        <div class="resena-estrellas" aria-label="<?= (int) $encuesta['calificacion'] ?> de 5 estrellas">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="<?= $i <= (int) $encuesta['calificacion'] ? 'activa' : 'inactiva' ?>">★</span>
                            <?php endfor; ?>
                        </div>

                        <p class="resena-comentario">
                            <?php if (!empty($encuesta['comentarios'])): ?>
                                <?= nl2br(htmlspecialchars($encuesta['comentarios'], ENT_QUOTES, 'UTF-8')) ?>
                            <?php else: ?>
                                <span class="sin-comentario">Sin comentarios.</span>
                            <?php endif; ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </section>

        <?php endif; ?>

        <footer>
            Gracias por compartir tu experiencia.
        </footer>

    </main>

</body>
</html>
