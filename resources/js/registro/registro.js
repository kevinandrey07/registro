const csrf = document.querySelector('meta[name="csrf-token"]').content;

const toDateInput = (v) => {
    if (!v) return '';
    return String(v).includes('T') ? String(v).split('T')[0] : String(v);
};

const setVal = (id, v) => {
    const el = document.getElementById(id);
    if (!el) return;
    el.value = (v ?? '');
};

const escapeHtml = (str) => {
    if (str === null || str === undefined) return '-';
    return String(str)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
};

const toggleObsEstado = (estado) => {
    const wrap = document.getElementById('estadoObsWrap');
    const txt = document.getElementById('estadoObservacion');
    if (!wrap || !txt) return;

    const requiere = (estado === 'INACTIVO' || estado === 'LISTA_NEGRA');

    wrap.classList.toggle('d-none', !requiere);

    txt.required = requiere;

    if (!requiere) txt.value = '';
};


document.addEventListener('submit', async (e) => {
    if (e.target.id === 'formCrear') {
        e.preventDefault();

        const data = new FormData(e.target);
        data.set('estado', 'ACTIVO');

        const res = await fetch('/personal', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json'
            },
            body: data
        });

        if (res.ok) {
            Swal.fire({
                icon: 'success',
                title: 'Persona creada',
                text: 'El registro fue guardado correctamente',
                timer: 1800,
                showConfirmButton: false
            }).then(() => location.reload());
            return;
        }

        if (res.status === 422) {
            const json = await res.json();
            const errores = Object.values(json.errors).flat().join('<br>');
            Swal.fire({
                icon: 'error',
                title: 'Error de validación',
                html: errores
            });
            return;
        }

        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'No se pudo crear la persona'
        });
    }
});

window.abrirEditar = async (id) => {
    const res = await fetch(`/personal/${id}`, {
        headers: { 'Accept': 'application/json' }
    });

    if (!res.ok) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'No se pudo cargar la información'
        });
        return;
    }

    const p = await res.json();

    setVal('editId', p.id);
    setVal('editCodigo', p.codigo);
    setVal('editCedula', p.cedula);
    setVal('editCorreo', p.correo);
    setVal('editNombres', p.nombres);
    setVal('editApellidos', p.apellidos);
    setVal('editGenero', p.genero);
    setVal('editRh', p.rh);
    setVal('editFecha', toDateInput(p.fecha_nacimiento));

    setVal('editOrientacionSexual', p.orientacion_sexual);
    setVal('editNumeroHijos', p.numero_hijos);

    setVal('editNumeroPersonal', p.numero_personal);
    setVal('editNumeroEmergencia', p.numero_emergencia);

    setVal('editCiudad', p.ciudad);
    setVal('editDireccion', p.direccion);
    setVal('editBarrio', p.barrio);

    setVal('editEps', p.eps);
    setVal('editArl', p.arl);
    setVal('editPension', p.pension);

    setVal('editCamisa', p.camisa);
    setVal('editPantalon', p.pantalon);
    setVal('editBotas', p.botas);

    setVal('editDepartamento', p.departamento);
    setVal('editArea', p.area);
    setVal('editSubarea', p.subarea);
    setVal('editCargo', p.cargo);

    setVal('editBanco', p.banco);
    setVal('editNumeroCuenta', p.numero_cuenta);

    setVal('editSalario', p.salario);
    setVal('editTipoContrato', p.tipo_contrato);
    setVal('editFechaContratoInicial', toDateInput(p.fecha_contrato_inicial));
    setVal('editDuracionContratoMeses', p.duracion_contrato_meses);

    setVal('editFechaRenovacion', toDateInput(p.fecha_renovacion));
    setVal('editFechaNoRenovacion', toDateInput(p.fecha_no_renovacion));

    setVal('editEstado', p.estado ?? 'ACTIVO');

    new bootstrap.Modal(document.getElementById('modalEditar')).show();
};

document.addEventListener('submit', async (e) => {
    if (e.target.id === 'formEditar') {
        e.preventDefault();

        const id = document.getElementById('editId').value;
        const data = new FormData(e.target);

        const res = await fetch(`/personal/${id}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json',
                'X-HTTP-Method-Override': 'PUT'
            },
            body: data
        });

        if (res.ok) {
            Swal.fire({
                icon: 'success',
                title: 'Actualizado',
                text: 'La persona fue actualizada correctamente',
                timer: 1800,
                showConfirmButton: false
            }).then(() => location.reload());
            return;
        }

        if (res.status === 422) {
            const json = await res.json();
            const errores = Object.values(json.errors).flat().join('<br>');
            Swal.fire({
                icon: 'error',
                title: 'Error de validación',
                html: errores
            });
            return;
        }

        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error al actualizar la persona'
        });
    }
});


window.abrirVer = async (id) => {
    const res = await fetch(`/personal/${id}`, {
        headers: { 'Accept': 'application/json' }
    });

    if (!res.ok) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'No se pudo cargar el detalle'
        });
        return;
    }

    const p = await res.json();
    const body = document.getElementById('verBody');

    const item = (label, value) => `
        <div class="col-md-6">
            <div class="border rounded p-2 bg-light">
                <div class="small text-muted">${escapeHtml(label)}</div>
                <div class="fw-semibold">${escapeHtml(value ?? '-')}</div>
            </div>
        </div>
    `;

    const title = (txt) => `
        <div class="col-12 mt-2">
            <h6 class="fw-bold mb-0">${escapeHtml(txt)}</h6>
            <hr class="mt-2">
        </div>
    `;

    body.innerHTML = `
        ${title('Identificación')}
        ${item('Código interno', p.codigo)}
        ${item('Número de documento', p.cedula)}
        ${item('Nombre(s)', p.nombres)}
        ${item('Apellido(s)', p.apellidos)}

        ${title('Datos personales')}
        ${item('Género', p.genero)}
        ${item('RH', p.rh)}
        ${item('Fecha nacimiento', toDateInput(p.fecha_nacimiento))}
        ${item('Edad', p.edad)}
        ${item('Orientación sexual', p.orientacion_sexual)}
        ${item('Número de hijos', p.numero_hijos)}

        ${title('Contacto')}
        ${item('Teléfono (personal)', p.numero_personal)}
        ${item('Celular (emergencia)', p.numero_emergencia)}
        ${item('Correo', p.correo)}
        ${item('Ciudad', p.ciudad)}
        ${item('Dirección', p.direccion)}
        ${item('Barrio', p.barrio)}

        ${title('Seguridad social y dotación')}
        ${item('EPS', p.eps)}
        ${item('ARL', p.arl)}
        ${item('Pensión', p.pension)}
        ${item('Camisa', p.camisa)}
        ${item('Pantalón', p.pantalon)}
        ${item('Botas', p.botas)}

        ${title('Información laboral')}
        ${item('Departamento', p.departamento)}
        ${item('Área', p.area)}
        ${item('Subárea', p.subarea)}
        ${item('Cargo', p.cargo)}
        ${item('Tipo contrato', p.tipo_contrato)}
        ${item('Salario', p.salario)}
        ${item('Fecha contrato inicial', toDateInput(p.fecha_contrato_inicial))}
        ${item('Duración contrato (meses)', p.duracion_contrato_meses)}
        ${item('Fecha renovación', toDateInput(p.fecha_renovacion))}
        ${item('Fecha no renovación', toDateInput(p.fecha_no_renovacion))}

        ${title('Información bancaria')}
        ${item('Banco', p.banco)}
        ${item('Número de cuenta', p.numero_cuenta)}

        ${title('Estado')}
        ${item('Estado', p.estado)}
        ${item('Observación estado', p.estado_observacion)}
    `;

    new bootstrap.Modal(document.getElementById('modalVer')).show();
};


window.abrirEstado = async (id) => {
    const res = await fetch(`/personal/${id}`, {
        headers: { 'Accept': 'application/json' }
    });

    if (!res.ok) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'No se pudo cargar el estado'
        });
        return;
    }

    const p = await res.json();

    document.getElementById('estadoId').value = p.id;
    document.getElementById('estadoSelect').value = p.estado ?? 'ACTIVO';

    const obs = document.getElementById('estadoObservacion');
    if (obs) obs.value = p.estado_observacion ?? '';

    toggleObsEstado(p.estado ?? 'ACTIVO');

    new bootstrap.Modal(document.getElementById('modalEstado')).show();
};

document.addEventListener('submit', async (e) => {
    if (e.target.id === 'formEstado') {
        e.preventDefault();

        const id = document.getElementById('estadoId').value;
        const estado = document.getElementById('estadoSelect').value;

        const observacionEl = document.getElementById('estadoObservacion');
        const estadoObs = observacionEl ? observacionEl.value.trim() : '';

        if ((estado === 'INACTIVO' || estado === 'LISTA_NEGRA') && !estadoObs) {
            Swal.fire({
                icon: 'warning',
                title: 'Falta observación',
                text: 'Debes escribir una observación para cambiar a INACTIVO o LISTA NEGRA.'
            });
            return;
        }

        const payload = {
            estado,
            estado_observacion: estadoObs
        };

        const res = await fetch(`/personal/${id}/estado`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrf,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-HTTP-Method-Override': 'PUT'
            },
            body: JSON.stringify(payload)
        });

        if (res.ok) {
            Swal.fire({
                icon: 'success',
                title: 'Estado actualizado',
                text: 'El estado fue actualizado correctamente',
                timer: 1800,
                showConfirmButton: false
            }).then(() => location.reload());
            return;
        }

        if (res.status === 422) {
            const json = await res.json();
            const errores = Object.values(json.errors).flat().join('<br>');
            Swal.fire({
                icon: 'error',
                title: 'Error de validación',
                html: errores
            });
            return;
        }

        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error al actualizar el estado'
        });
    }
});


document.addEventListener('change', (e) => {
    if (e.target && e.target.id === 'estadoSelect') {
        toggleObsEstado(e.target.value);
    }
});


document.addEventListener('input', (e) => {
    if (e.target.name === 'cedula') {
        const cedula = e.target.value.replace(/\D/g, '');
        if (cedula.length >= 4) {
            const ultimos4 = cedula.slice(-4);
            const codigo = parseInt(ultimos4, 10) + 2;

            const codigoPreview = document.getElementById('codigoPreview');
            if (codigoPreview) codigoPreview.value = codigo;

            const editCodigo = document.getElementById('editCodigo');
            if (editCodigo) editCodigo.value = codigo;
        }
    }
});

document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('form[method="GET"]');
    if (!form) return;

    const searchInput = form.querySelector('input[name="search"]');
    const selects = form.querySelectorAll('select');

    let typingTimer;

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(() => form.submit(), 600);
        });
    }

    selects.forEach(select => {
        select.addEventListener('change', () => form.submit());
    });
});
