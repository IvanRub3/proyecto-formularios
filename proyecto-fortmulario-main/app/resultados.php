<?php

require_once 'includes/config.php';
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

$nombre = $_GET['nombre'] ?? 'Anonimo';
$categoria = $_GET['categoria'] ?? 'GOTY';
$plataforma = $_GET['plataforma'] ?? '';
$comentario = $_GET['comentario'] ?? '';

if (!is_string($nombre) ||
    !is_string($categoria) ||
    !is_string($plataforma) ||
    !is_string($comentario)) {

    header('Location: index.php?error=Datos incorrectos');
    exit;
}

$juegosFiltrados = filtrarPorCategoria(
    $juegos,
    $categoria
);

$juegosFiltrados = ordenarJuegos($juegosFiltrados);

$media = calcularMedia($juegosFiltrados);

$mejorJuego = obtenerJuegoMejorValorado($juegosFiltrados);

include 'includes/header.php';
?>

<h2>🏆 Resultados de The Game Awards</h2>

<p><?php echo saludarParticipante($nombre); ?></p>

<p>
    <strong>Categoria:</strong>
    <?php echo htmlspecialchars($categoria); ?>
</p>

<p>
    <strong>Plataforma favorita:</strong>
    <?php
    echo htmlspecialchars(
        $plataformas[$plataforma] ?? $plataforma
    );
    ?>
</p>

<h3>Videojuegos nominados</h3>
<p class="note">Las puntuaciones son ficticias, utilizadas para practicar las funciones PHP. No representan votos ni notas oficiales.</p>

<?php if (count($juegosFiltrados) > 0): ?>

    <div class="games">
    <?php foreach ($juegosFiltrados as $juego): ?>

        <div class="card">

            <h3>
                <?php echo htmlspecialchars($juego['nombre']); ?>
            </h3>

            <p>
                <?php echo htmlspecialchars($juego['descripcion']); ?>
            </p>

            <p>
                <strong>Plataforma:</strong>
                <?php echo htmlspecialchars($juego['plataforma']); ?>
            </p>

            <p>
                <strong>Puntuacion:</strong>
                <?php echo $juego['puntuacion']; ?>/100
            </p>

            <p>
                <?php echo generarEstrellas($juego['puntuacion']); ?>
            </p>

        </div>

    <?php endforeach; ?>
    </div>

<?php else: ?>

    <p>No hay videojuegos en esta categoria.</p>

<?php endif; ?>

<h3>📊 Resumen de la categoria</h3>

<div class="card summary">

    <p>
        <strong>Numero de videojuegos:</strong>
        <?php echo count($juegosFiltrados); ?>
    </p>

    <p>
        <strong>Puntuacion media:</strong>
        <?php echo number_format($media, 2, ',', '.'); ?>
    </p>

    <?php if (!empty($mejorJuego)): ?>

        <p>
            <strong>🏆 Videojuego mejor valorado:</strong>
            <?php echo htmlspecialchars($mejorJuego['nombre']); ?>
        </p>

        <p>
            <strong>Puntuacion:</strong>
            <?php echo $mejorJuego['puntuacion']; ?>/100
        </p>

    <?php endif; ?>

</div>

<?php if (!empty($comentario)): ?>

    <h3>Comentario del participante</h3>

    <div class="card">
        <?php echo htmlspecialchars($comentario); ?>
    </div>

<?php endif; ?>

<a class="back" href="index.php">Volver al formulario</a>

<?php include 'includes/footer.php'; ?>