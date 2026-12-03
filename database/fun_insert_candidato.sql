CREATE OR REPLACE FUNCTION fun_insert_candidato(
    wid_candidato      tab_candidatos.id_candidato%TYPE,
    wnom_candidato     tab_candidatos.nom_candidato%TYPE,
    wape_candidato     tab_candidatos.ape_candidato%TYPE,
    wtel_candidato     tab_candidatos.tel_candidato%TYPE,
    wcorreo_candidato  tab_candidatos.correo_candidato%TYPE,
    wciu_candidato     tab_candidatos.ciu_candidato%TYPE,
    wlink_enin         tab_candidatos.link_enin%TYPE,
    wmay_formacion     tab_candidatos.may_formacion%TYPE
) RETURNS BOOLEAN AS
$$
BEGIN
    INSERT INTO tab_candidatos (
        id_candidato,
        nom_candidato,
        ape_candidato,
        tel_candidato,
        correo_candidato,
        ciu_candidato,
        link_enin,
        may_formacion
    ) VALUES (
        wid_candidato,
        wnom_candidato,
        wape_candidato,
        wtel_candidato,
        wcorreo_candidato,
        wciu_candidato,
        wlink_enin,
        wmay_formacion
    );

    IF FOUND THEN
        RETURN TRUE;
    ELSE
        RETURN FALSE;
    END IF;
END;
$$
LANGUAGE plpgsql;