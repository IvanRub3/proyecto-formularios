<?php

function filtrarPorCategoria(array $juegos, string $categoria): array {
    $resultado = [];

    foreach ($juegos as $juego) {
        if ($juego['categoria'] === $categoria) {
            $resultado[] = $juego;
        }
    }

    return $resultado;
}

function calcularMedia(array $juegos): float {
    $total = 0;

    foreach ($juegos as $juego) {
        $total += $juego['puntuacion'];
    }

    if (count($juegos) == 0) {
        return 0;
    }

    return $total / count($juegos);
}

function saludarParticipante(string $nombre): string {
    return "Bienvenido, <strong>" .
        htmlspecialchars($nombre) .
        "</strong>, a " . NOMBRE_APP;
}

function generarEstrellas(int $puntuacion): string {
    $cantidad = round($puntuacion / 20);
    $estrellas = "";

    for ($i = 0; $i < $cantidad; $i++) {
        $estrellas .= "⭐";
    }

    return $estrellas;
}

function obtenerJuegoMejorValorado(array $juegos): array {
    $mejor = [];

    foreach ($juegos as $juego) {
        if (empty($mejor) ||
            $juego['puntuacion'] > $mejor['puntuacion']) {

            $mejor = $juego;
        }
    }

    return $mejor;
}

function ordenarJuegos(array $juegos): array {
    usort($juegos, function ($a, $b) {
        return $b['puntuacion'] <=> $a['puntuacion'];
    });

    return $juegos;
}