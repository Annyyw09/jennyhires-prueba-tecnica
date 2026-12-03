<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit();
}

$sql = "
    SELECT 
        v.id_vacante,
        v.nom_vacante,
        v.ciu_vacante,
        v.modalidad,
        a.nom_area
    FROM tab_vacante v
    INNER JOIN tab_areas a ON v.id_area = a.id_area
    WHERE v.activa = TRUE
    ORDER BY v.id_vacante ASC
";

$stmt = $pdo->query($sql);
echo json_encode($stmt->fetchAll());