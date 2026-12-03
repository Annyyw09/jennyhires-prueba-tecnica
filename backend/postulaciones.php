<?php
require_once 'config.php';
require_once 'helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    responderJSON(405, ['ok' => false, 'error' => 'Método no permitido.']);
}

$idVacante = $_GET['id_vacante'] ?? '';
$estado = $_GET['estado'] ?? '';

$sql = "
    SELECT
        p.id_postulacion,
        p.id_vacante,
        p.id_candidato,
        p.resumen_pro,
        p.Hoja_vida AS hoja_vida,
        p.fecha_postulacion,
        p.estado,
        c.nom_candidato,
        c.ape_candidato,
        c.correo_candidato,
        c.tel_candidato,
        c.ciu_candidato,
        v.nom_vacante,
        v.modalidad,
        a.nom_area
    FROM tab_postulaciones p
    INNER JOIN tab_candidatos c ON p.id_candidato = c.id_candidato
    INNER JOIN tab_vacante v ON p.id_vacante = v.id_vacante
    INNER JOIN tab_areas a ON v.id_area = a.id_area
    WHERE 1=1
";

$params = [];

if ($idVacante !== '') {
    if (!ctype_digit((string)$idVacante)) {
        responderJSON(400, ['ok' => false, 'error' => 'El parámetro id_vacante debe ser numérico.']);
    }
    $sql .= " AND p.id_vacante = :id_vacante";
    $params[':id_vacante'] = (int)$idVacante;
}

if ($estado !== '') {
    if (!ctype_digit((string)$estado) || (int)$estado < 1 || (int)$estado > 5) {
        responderJSON(400, ['ok' => false, 'error' => 'El parámetro estado debe estar entre 1 y 5.']);
    }
    $sql .= " AND p.estado = :estado";
    $params[':estado'] = (int)$estado;
}

$sql .= " ORDER BY p.fecha_postulacion DESC, p.id_postulacion DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$postulaciones = $stmt->fetchAll();

$catalogo = catalogoEstadosPostulacion();
foreach ($postulaciones as &$fila) {
    $codigo = (int)$fila['estado'];
    $fila['estado_texto'] = $catalogo[$codigo] ?? 'Desconocido';
}

responderJSON(200, [
    'ok' => true,
    'total' => count($postulaciones),
    'filtros' => [
        'id_vacante' => $idVacante !== '' ? (int)$idVacante : null,
        'estado' => $estado !== '' ? (int)$estado : null,
    ],
    'data' => $postulaciones
]);