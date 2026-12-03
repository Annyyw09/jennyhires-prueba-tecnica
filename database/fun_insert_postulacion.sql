CREATE OR REPLACE FUNCTION fun_insert_postulacion(
    wid_vacante        tab_postulaciones.id_vacante%TYPE,
    wid_candidato      tab_postulaciones.id_candidato%TYPE,
    wresumen_pro       tab_postulaciones.resumen_pro%TYPE,
    whoja_vida         tab_postulaciones.Hoja_vida%TYPE,
    westado            tab_postulaciones.estado%TYPE
) RETURNS BOOLEAN AS
$$
BEGIN
    INSERT INTO tab_postulaciones (
        id_vacante,
        id_candidato,
        resumen_pro,
        Hoja_vida,
        fecha_postulacion,
        estado
    ) VALUES (
        wid_vacante,
        wid_candidato,
        wresumen_pro,
        whoja_vida,
        CURRENT_DATE,
        COALESCE(westado, 1)
    );

    IF FOUND THEN
        RETURN TRUE;
    ELSE
        RETURN FALSE;
    END IF;
END;
$$
LANGUAGE plpgsql;