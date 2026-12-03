-- Áreas
INSERT INTO tab_areas (id_area, nom_area) VALUES
(1, 'Ingeniería y Desarrollo'),
(2, 'Inteligencia Artificial'),
(3, 'Talento y Operaciones');

-- Vacantes
INSERT INTO tab_vacante (
    id_vacante, nom_vacante, id_area, fecha_publicacion, fecha_cierre,
    hora_inicio, hora_final, modalidad, ciu_vacante, tipo_contrato,
    funciones, años_expe, nivel_educativo, activa
) VALUES
(
    101, 'Desarrollador Backend PHP / PostgreSQL', 1, '2026-12-01', '2026-12-30',
    '08:00:00', '17:00:00', 2, 'Remoto', 1,
    'Diseñar APIs REST, modelar bases de datos relacionales en PostgreSQL y mantener servicios críticos.',
    2, 6, TRUE
),
(
    102, 'AI Prompt & Workflow Engineer', 2, '2026-12-01', '2027-01-15',
    '09:00:00', '18:00:00', 3, 'Bucaramanga / Remoto', 2,
    'Evaluar modelos de lenguaje, diseñar prompts estructurados y automatizar flujos de reclutamiento.',
    1, 6, TRUE
),
(
    103, 'Frontend Developer HTML / JS', 1, '2026-12-02', '2026-12-28',
    '08:00:00', '17:00:00', 1, 'Piedecuesta', 1,
    'Construir interfaces web rápidas, accesibles y conectadas a servicios backend en JSON.',
    1, 5, TRUE
);

-- Candidatos (id_candidato = cédula, tel_candidato >= 2999999999)
INSERT INTO tab_candidatos (
    id_candidato, nom_candidato, ape_candidato, tel_candidato,
    correo_candidato, ciu_candidato, link_enin, may_formacion
) VALUES
(
    1098765432, 'Valeria', 'Rojas', 3154829104,
    'valeria.rojas@ejemplo.com', 'Bucaramanga', 'https://linkedin.com/in/valeriarojas', 6
),
(
    1005234891, 'Andrés', 'Quintero', 3017745210,
    'andres.quintero@ejemplo.com', 'Piedecuesta', 'https://linkedin.com/in/andresquintero', 7
),
(
    1095812340, 'Camila', 'Navarro', 3206619087,
    'camila.navarro@ejemplo.com', 'Floridablanca', 'https://linkedin.com/in/camilanavarro', 6
);

-- Postulaciones (resumen_pro >= 50 caracteres; estado 1..5)
INSERT INTO tab_postulaciones (
    id_vacante, id_candidato, resumen_pro, Hoja_vida, fecha_postulacion, estado
) VALUES
(
    101, 1098765432,
    'Desarrolladora con experiencia en PHP, SQL relacional, diseño de APIs y construcción de aplicaciones web.',
    'https://ejemplo.com/cvs/valeria_rojas.pdf', '2026-12-02', 3
),
(
    102, 1005234891,
    'Ingeniero enfocado en automatización, prompts, evaluación de respuestas de IA y pruebas técnicas de software.',
    'https://ejemplo.com/cvs/andres_quintero.pdf', '2026-12-02', 2
),
(
    101, 1095812340,
    'Desarrolladora web con sólidos fundamentos en bases de datos, consultas estructuradas y lógica de programación.',
    'https://ejemplo.com/cvs/camila_navarro.pdf', '2026-12-03', 1
);