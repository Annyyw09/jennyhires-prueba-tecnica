<?php

function responderJSON(int $statusCode, array $payload): void
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit();
}

function leerEntradaJSON(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return $_POST ?: [];
    }

    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function catalogoEstadosPostulacion(): array
{
    return [
        1 => 'Recibida',
        2 => 'En revisión',
        3 => 'Entrevista',
        4 => 'Oferta',
        5 => 'Rechazada',
    ];
}