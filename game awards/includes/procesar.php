<?php

require_once 'includes/config.php';
require_once 'includes/datos.php';

$nombre = $_POST['nombre'] ?? '';
$categoria = $_POST['categoria'] ?? '';
$plataforma = $_POST['plataforma'] ?? '';
$comentario = $_POST['comentario'] ?? '';

if (!is_string($nombre) ||
    !is_string($categoria) ||
    !is_string($plataforma) ||
    !is_string($comentario)) {

    header('Location: index.php?error=Datos incorrectos');
    exit;
}

$nombre = trim($nombre);
$comentario = trim($comentario);

if (empty($nombre) ||
    empty($categoria) ||
    empty($plataforma)) {

    header('Location: index.php?error=Completa los campos obligatorios');
    exit;
}

if (!in_array($categoria, $categorias, true)) {

    header('Location: index.php?error=Categoria incorrecta');
    exit;
}

if (!isset($plataformas[$plataforma])) {

    header('Location: index.php?error=Plataforma incorrecta');
    exit;
}

if (strlen($nombre) > 80 || strlen($comentario) > 500) {

    header('Location: index.php?error=Texto demasiado largo');
    exit;
}

$parametros = http_build_query([
    'nombre' => $nombre,
    'categoria' => $categoria,
    'plataforma' => $plataforma,
    'comentario' => $comentario
]);

header('Location: resultados.php?' . $parametros);
exit;