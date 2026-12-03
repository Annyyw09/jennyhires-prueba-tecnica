<?php
require_once 'config.php';
require_once 'helpers.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->query("
        SELECT
            id_candidato,
            nom_candidato,
            ape_candidato,
            tel_candidato,
            correo_candidato,
            ciu_candidato,
            link_enin,
            may_formacion
        FROM tab_candidatos
        ORDER BY nom_candidato ASC, ape_candidato ASC
    ");
    $candidatos = $stmt->fetchAll();

    responderJSON(200, [
        'ok' => true,
        'total' => count($candidatos),
        'data' => $candidatos
    ]);
}

if ($method === 'POST') {
    $data = leerEntradaJSON();

    $idCandidato     = isset($data['id_candidato']) && $data['id_candidato'] !== '' ? (int)$data['id_candidato'] : null;
    $nomCandidato    = trim((string)($data['nom_candidato'] ?? ''));
    $apeCandidato    = trim((string)($data['ape_candidato'] ?? ''));
    $telCandidato    = isset($data['tel_candidato']) && $data['tel_candidato'] !== '' ? (int)$data['tel_candidato'] : null;
    $correoCandidato = trim((string)($data['correo_candidato'] ?? ''));
    $ciuCandidato    = trim((string)($data['ciu_candidato'] ?? ''));
    $linkEnin        = trim((string)($data['link_enin'] ?? ''));
    $mayFormacion    = isset($data['may_formacion']) && $data['may_formacion'] !== '' ? (int)$data['may_formacion'] : null;

    // Postulación opcional
    $idVacante  = isset($data['id_vacante']) && $data['id_vacante'] !== '' ? (int)$data['id_vacante'] : null;
    $estado     = isset($data['estado']) && $data['estado'] !== '' ? (int)$data['estado'] : 1;
    $resumenPro = trim((string)($data['resumen_pro'] ?? ''));
    $hojaVida   = trim((string)($data['hoja_vida'] ?? ''));

    if (!$idCandidato || $idCandidato <= 0) {
        responderJSON(400, ['ok' => false, 'error' => 'La cédula (id_candidato) es obligatoria.']);
    }
    if (mb_strlen($nomCandidato) < 2 || mb_strlen($apeCandidato) < 2) {
        responderJSON(400, ['ok' => false, 'error' => 'Nombre y apellido deben tener al menos 2 caracteres.']);
    }
    if (!$telCandidato || $telCandidato < 2999999999) {
        responderJSON(400, ['ok' => false, 'error' => 'El teléfono debe ser mayor o igual a 2999999999.']);
    }
    if (!filter_var($correoCandidato, FILTER_VALIDATE_EMAIL) || mb_strlen($correoCandidato) > 100) {
        responderJSON(400, ['ok' => false, 'error' => 'Correo inválido o mayor a 100 caracteres.']);
    }
    if (mb_strlen($ciuCandidato) < 3) {
        responderJSON(400, ['ok' => false, 'error' => 'La ciudad debe tener al menos 3 caracteres.']);
    }
    if ($linkEnin !== '' && mb_strlen($linkEnin) < 5) {
        responderJSON(400, ['ok' => false, 'error' => 'El enlace de LinkedIn debe tener al menos 5 caracteres.']);
    }
    if ($mayFormacion !== null && ($mayFormacion < 1 || $mayFormacion > 9)) {
        responderJSON(400, ['ok' => false, 'error' => 'La formación debe estar entre 1 y 9.']);
    }

    $estadosValidos = catalogoEstadosPostulacion();
    if ($idVacante !== null) {
        if (!array_key_exists($estado, $estadosValidos)) {
            responderJSON(400, ['ok' => false, 'error' => 'El estado debe estar entre 1 y 5.']);
        }
        if (mb_strlen($resumenPro) < 50) {
            responderJSON(400, ['ok' => false, 'error' => 'El resumen profesional debe tener al menos 50 caracteres.']);
        }
    }

    try {
        $pdo->beginTransaction();

        // Si el candidato ya existe por cédula, no lo duplicamos; si es nuevo, llamamos a fun_insert_candidato
        $stmtExiste = $pdo->prepare("SELECT 1 FROM tab_candidatos WHERE id_candidato = :id_candidato");
        $stmtExiste->execute([':id_candidato' => $idCandidato]);

        if (!$stmtExiste->fetchColumn()) {
            $stmtFunc = $pdo->prepare("
                SELECT fun_insert_candidato(?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmtFunc->execute([
                $idCandidato,
                $nomCandidato,
                $apeCandidato,
                $telCandidato,
                $correoCandidato,
                $ciuCandidato,
                $linkEnin !== '' ? $linkEnin : null,
                $mayFormacion
            ]);

            $insertado = filter_var($stmtFunc->fetchColumn(), FILTER_VALIDATE_BOOLEAN);
            if (!$insertado) {
                throw new RuntimeException("La función fun_insert_candidato retornó FALSE.");
            }
        }

        if ($idVacante !== null) {
            $stmtPost = $pdo->prepare("
                SELECT fun_insert_postulacion(?, ?, ?, ?, ?)
            ");
            $stmtPost->execute([
                $idVacante,
                $idCandidato,
                $resumenPro,
                $hojaVida !== '' ? $hojaVida : null,
                $estado
            ]);

            $postulado = filter_var($stmtPost->fetchColumn(), FILTER_VALIDATE_BOOLEAN);
            if (!$postulado) {
                throw new RuntimeException("La función fun_insert_postulacion retornó FALSE.");
            }
        }

        $pdo->commit();

        responderJSON(201, [
            'ok' => true,
            'mensaje' => 'Candidato registrado correctamente mediante función SQL.',
            'id_candidato' => $idCandidato
        ]);
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $sqlState = $e->errorInfo[0] ?? '';
        if ($sqlState === '23505') {
            responderJSON(409, ['ok' => false, 'error' => 'El candidato ya está postulado a esa vacante.']);
        }
        if ($sqlState === '23503') {
            responderJSON(400, ['ok' => false, 'error' => 'La vacante indicada no existe.']);
        }

        responderJSON(500, [
            'ok' => false,
            'error' => 'Error al ejecutar la función en PostgreSQL.',
            'detalle' => $e->getMessage()
        ]);
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        responderJSON(500, [
            'ok' => false,
            'error' => $e->getMessage()
        ]);
    }
}

responderJSON(405, ['ok' => false, 'error' => 'Método no permitido.']);