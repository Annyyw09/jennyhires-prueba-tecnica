const API_BASE = '../backend';

const formCandidato = document.getElementById('form-candidato');
const btnGuardar = document.getElementById('btn-guardar');
const selectVacanteForm = document.getElementById('id_vacante');
const camposPostulacion = document.getElementById('campos-postulacion');
const resumenProInput = document.getElementById('resumen_pro');
const contadorResumen = document.getElementById('contador-resumen');
const filtroVacante = document.getElementById('filtro-vacante');
const filtroEstado = document.getElementById('filtro-estado');
const mensajeForm = document.getElementById('mensaje-form');
const tablaPostulaciones = document.getElementById('tabla-postulaciones');
const tablaCandidatos = document.getElementById('tabla-candidatos');

function escaparHTML(valor) {
    if (valor === null || valor === undefined) return '';
    const div = document.createElement('div');
    div.textContent = String(valor);
    return div.innerHTML;
}

function mostrarAlerta(tipo, texto) {
    mensajeForm.className = `alert alert-${tipo}`;
    mensajeForm.textContent = texto;
}

function limpiarAlerta() {
    mensajeForm.className = 'alert';
    mensajeForm.textContent = '';
}

function actualizarContadorResumen() {
    const longitud = resumenProInput.value.trim().length;
    contadorResumen.textContent = `${longitud} / 50`;
    contadorResumen.style.color = longitud >= 50 ? '#15803d' : '#64748b';
}

selectVacanteForm.addEventListener('change', () => {
    camposPostulacion.style.display = selectVacanteForm.value ? 'block' : 'none';
    actualizarContadorResumen();
});

resumenProInput.addEventListener('input', actualizarContadorResumen);

// Extrae arreglo de respuesta tanto si el backend devuelve { data: [...] } como si devuelve [...]
function extraerLista(payload) {
    if (Array.isArray(payload)) return payload;
    if (payload && Array.isArray(payload.data)) return payload.data;
    return [];
}

async function cargarVacantes() {
    try {
        const res = await fetch(`${API_BASE}/vacantes.php`);
        const json = await res.json();
        const vacantes = extraerLista(json);

        vacantes.forEach((v) => {
            const etiqueta = v.nom_area ? `${v.nom_vacante} (${v.nom_area})` : v.nom_vacante;
            selectVacanteForm.add(new Option(etiqueta, v.id_vacante));
            filtroVacante.add(new Option(v.nom_vacante, v.id_vacante));
        });
    } catch (error) {
        console.error('Error al cargar vacantes:', error);
    }
}

async function cargarCandidatos() {
    try {
        const res = await fetch(`${API_BASE}/candidatos.php`);
        const json = await res.json();
        const candidatos = extraerLista(json);

        if (!res.ok) {
            tablaCandidatos.innerHTML = `<tr><td colspan="5" class="empty">${escaparHTML(json.error || 'Error al cargar candidatos.')}</td></tr>`;
            return;
        }

        if (candidatos.length === 0) {
            tablaCandidatos.innerHTML = '<tr><td colspan="5" class="empty">No hay candidatos registrados todavía.</td></tr>';
            return;
        }

        tablaCandidatos.innerHTML = candidatos.map((c) => `
            <tr>
                <td>${escaparHTML(c.id_candidato)}</td>
                <td><strong>${escaparHTML(c.nom_candidato)} ${escaparHTML(c.ape_candidato)}</strong></td>
                <td>${escaparHTML(c.correo_candidato)}</td>
                <td>${escaparHTML(c.ciu_candidato)}</td>
                <td>${escaparHTML(c.tel_candidato)}</td>
            </tr>
        `).join('');
    } catch (error) {
        tablaCandidatos.innerHTML = '<tr><td colspan="5" class="empty">No se pudo conectar con candidatos.php.</td></tr>';
    }
}

async function cargarPostulaciones() {
    const params = new URLSearchParams();

    if (filtroVacante.value !== '') {
        params.append('id_vacante', filtroVacante.value);
    }
    if (filtroEstado.value !== '') {
        params.append('estado', filtroEstado.value);
    }

    const queryString = params.toString();
    const url = queryString
        ? `${API_BASE}/postulaciones.php?${queryString}`
        : `${API_BASE}/postulaciones.php`;

    try {
        const res = await fetch(url);
        const json = await res.json();
        const postulaciones = extraerLista(json);

        if (!res.ok) {
            tablaPostulaciones.innerHTML = `<tr><td colspan="4" class="empty">${escaparHTML(json.error || 'Error al filtrar postulaciones.')}</td></tr>`;
            return;
        }

        if (postulaciones.length === 0) {
            tablaPostulaciones.innerHTML = '<tr><td colspan="4" class="empty">No hay postulaciones con los filtros actuales.</td></tr>';
            return;
        }

        tablaPostulaciones.innerHTML = postulaciones.map((p) => `
            <tr>
                <td>
                    <strong>${escaparHTML(p.nom_candidato)} ${escaparHTML(p.ape_candidato)}</strong><br>
                    <small style="color:#64748b">${escaparHTML(p.correo_candidato)}</small>
                </td>
                <td>
                    ${escaparHTML(p.nom_vacante)}<br>
                    <small style="color:#64748b">${escaparHTML(p.nom_area || '')}</small>
                </td>
                <td>
                    <span class="badge estado-${escaparHTML(p.estado)}">${escaparHTML(p.estado_texto || `Estado ${p.estado}`)}</span>
                </td>
                <td>${escaparHTML(p.fecha_postulacion || '-')}</td>
            </tr>
        `).join('');
    } catch (error) {
        tablaPostulaciones.innerHTML = '<tr><td colspan="4" class="empty">No se pudo conectar con postulaciones.php.</td></tr>';
    }
}

formCandidato.addEventListener('submit', async (event) => {
    event.preventDefault();
    limpiarAlerta();

    const payload = {
        id_candidato: document.getElementById('id_candidato').value.trim(),
        nom_candidato: document.getElementById('nom_candidato').value.trim(),
        ape_candidato: document.getElementById('ape_candidato').value.trim(),
        tel_candidato: document.getElementById('tel_candidato').value.trim(),
        correo_candidato: document.getElementById('correo_candidato').value.trim(),
        ciu_candidato: document.getElementById('ciu_candidato').value.trim(),
        link_enin: document.getElementById('link_enin').value.trim(),
        may_formacion: document.getElementById('may_formacion').value,
        id_vacante: selectVacanteForm.value,
        estado: document.getElementById('estado').value,
        resumen_pro: resumenProInput.value.trim(),
        hoja_vida: document.getElementById('hoja_vida').value.trim()
    };

    btnGuardar.disabled = true;
    btnGuardar.textContent = 'Guardando...';

    try {
        const res = await fetch(`${API_BASE}/candidatos.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });

        const data = await res.json();

        if (!res.ok) {
            mostrarAlerta('error', data.error || 'No se pudo guardar el candidato.');
            return;
        }

        mostrarAlerta('success', data.mensaje || 'Candidato guardado correctamente.');
        formCandidato.reset();
        camposPostulacion.style.display = 'none';
        actualizarContadorResumen();

        await Promise.all([cargarCandidatos(), cargarPostulaciones()]);
    } catch (error) {
        mostrarAlerta('error', 'Error de red al comunicarse con el backend.');
    } finally {
        btnGuardar.disabled = false;
        btnGuardar.textContent = 'Guardar Candidato';
    }
});

filtroVacante.addEventListener('change', cargarPostulaciones);
filtroEstado.addEventListener('change', cargarPostulaciones);

// Carga inicial
cargarVacantes();
cargarCandidatos();
cargarPostulaciones();