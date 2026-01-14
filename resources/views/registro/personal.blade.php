@extends('layouts.app')

@section('title', 'Personal')

@section('content')
    @vite(['resources/css/registro/registro.css', 'resources/js/registro/registro.js'])

    @php
        $optGenero = ['M', 'F'];

        $optRh = ['O+', 'O-', 'A+', 'A-', 'AB+', 'AB-', 'B+', 'B-'];

        $optCiudad = [
            'CAMPOALEGRE',
            'GIGANTE',
            'HOBO',
            'IQUIRA',
            'NEIVA',
            'PALERMO',
            'RIVERA',
            'RIVERITA',
            'TELLO',
            'YAGUARA',
        ];

        $optOrientacion = ['BISEXUAL', 'HETEROSEXUAL', 'HOMOSEXUAL', 'LESBIANA'];

        $optEps = ['ASMET SALUD', 'NUEVA EPS', 'NUEVA EPS (SANITAS)', 'NUEVAS EPS', 'SALUD TOTAL', 'SANITAS'];

        $optArl = ['POSITIVA'];

        $optPension = ['COLFONDOS', 'COLPENSIONES', 'PORVENIR', 'PROTECCION'];

        $optCamisa = ['S', 'M', 'L', 'XL', 'XXL'];

        $optPantalon = [
            '10',
            '12',
            '14',
            '16',
            '18',
            '28',
            '28-30',
            '30',
            '32',
            '33',
            '34',
            '35',
            '36',
            '38',
            '40',
            '42',
            '44',
            '46',
            '48',
        ];

        $optBotas = ['26', '32', '34', '35', '36', '37', '38', '39', '40', '41', '42', '43'];

        $optDepartamento = [
            'DPTO. CALIDAD',
            'DPTO. CONTABILIDAD',
            'DPTO. GERENCIA',
            'DPTO. PRODUCCIÓN',
            'DPTO. TALENTO HUMANO',
        ];

        $optArea = [
            'ADMINISTRACION',
            'ALMACEN',
            'AMBIENTAL',
            'AUXILIAR PLANTA',
            'EMPAQUE DE HIELO',
            'EXPORTACION',
            'MANTENIMIENTO',
            'NACIONAL',
            'OFICIOS VARIOS EXTERNOS',
            'PASANTE SENA',
            'SANITIZACION',
            'SUPERNUMERARIO',
            'TALENTO HUMANO',
            'VISCERAS',
        ];

        $optSubarea = [
            'ALMACEN',
            'AREA GRIS',
            'ASESOR SST',
            'AUXILIAR ADMINISTRATIVO',
            'AUXILIAR CONTABLE',
            'AUXILIAR DE CALIDAD',
            'AUXILIAR DE SISTEMA DE GESTION Y ETIQUETADO',
            'AUXILIAR PLANTA',
            'AUXILIAR SST',
            'AUXILIAR TALENTO HUMANO',
            'BODEGA',
            'CONDUCTOR',
            'COORDINADOR',
            'COORDINADOR AMBIENTAL',
            'COORDINADOR DE MANTENIMIENTO',
            'CORTE V',
            'CUARTOS FRIOS',
            'DESPIELADORA',
            'DIRECTOR ADMI. Y FINANCIERA',
            'DIRECTOR DE CALIDAD',
            'DIRECTOR DE PRODUCCION',
            'DIRECTOR DE TALENTO HUMANO Y SST',
            'ELECTRICO',
            'EMPAQUE',
            'EMPAQUE DE HIELO',
            'EXPORTACION',
            'FILETE',
            'GERENCIA',
            'HIELERA',
            'HIGIENE Y SANIDAD',
            'LOGISTICA',
            'MANTENIMIENTO',
            'MAQUILLAJE',
            'OFICIOS VARIOS EXTERNOS',
            'OFICIOS VARIOS PETAR',
            'PASANTE',
            'PERSONAL OPERATIVO DE LA PLANTA PRODUCTORA DE ACEITE DE PESCADO',
            'REVISOR FISCAL',
            'SANITIZACION DIURNA',
            'SANITIZACION NOCTURNA',
            'SILVIO',
            'SUPERNUMERARIO',
            'SUPERVISOR-AREA GRIS',
            'SUPERVISOR-CALIDAD',
            'SUPERVISOR-CUARTOS FRIOS',
            'SUPERVISOR-EMPAQUE',
            'SUPERVISOR-FILETE',
        ];

        $optCargo = [
            'ALMACENISTA',
            'AUXILIAR ADMINISTRATIVO',
            'AUXILIAR CONTABLE',
            'AUXILIAR DE PLANTA',
            'AUXILIAR DE PRODUCCIÓN',
            'AUXILIAR DE SISTEMA DE GESTION Y ETIQUETADO',
            'AUXILIAR MANTENIMIENTO',
            'AUXILIAR SST',
            'AUXILIAR TALENTO HUMANO',
            'CONDUCTOR',
            'CONTADOR',
            'CONTRATISTA PARAFISCAL',
            'CONTRATISTA SST',
            'COORDINADOR AMBIENTAL',
            'COORDINADOR DE MANTENIMIENTO',
            'COORDINADOR DE PLANTA',
            'DIRECTOR DE PRODUCCION',
            'DIRECTOR DE TALENTO HUMANO Y SST',
            'GERENTE GENERAL',
            'HIELERO',
            'JEFE DE SALA',
            'OBRERO DE EVISCERADO',
            'OBRERO DE PROCESAMIENTO',
            'OFICIOS VARIOS',
            'PASANTE-LECTIVA',
            'PASANTE-PRODUCTIVA',
            'SANITIZACION',
            'SUPERNUMERARIO',
            'SUPERVISOR',
            'VISCERO',
        ];

        $optBanco = ['BANCO AGRARIO', 'BANCO CAJA SOCIAL', 'BANCOLOMBIA', 'BANCOLOMBIA NEQUI', 'DAVIVIENDA', 'NEQUI'];

        $optDuracionMeses = ['3', '6', '12', '24', '36', '48', '60', '84', '120', '132'];
    @endphp

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-xl-11">

                <div class="card shadow-sm">

                    <div class="card-body">

                        <div class="card mb-3">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#modalCrear">
                                    + Agregar persona
                                </button>
                            </div>
                        </div>

                        <div class="card mb-3">
                            <div class="card-body">
                                <form method="GET" class="row g-2 align-items-end">

                                    <div class="col-md-4">
                                        <label class="form-label">Buscar</label>
                                        <input type="text" name="search" class="form-control"
                                            placeholder="Buscar por cédula o nombre" value="{{ request('search') }}">
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Estado</label>
                                        <select name="estado" class="form-select">
                                            <option value="TODOS" @selected(request('estado') === 'TODOS' || !request('estado'))>
                                                Todos
                                            </option>
                                            <option value="ACTIVO" @selected(request('estado') === 'ACTIVO')>Activo</option>
                                            <option value="INACTIVO" @selected(request('estado') === 'INACTIVO')>Inactivo</option>
                                            <option value="LISTA_NEGRA" @selected(request('estado') === 'LISTA_NEGRA')>
                                                Lista negra
                                            </option>
                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Mostrar</label>
                                        <select name="per_page" class="form-select">
                                            @foreach ([5, 10, 15] as $n)
                                                <option value="{{ $n }}" @selected((int) request('per_page', 10) === $n)>
                                                    {{ $n }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                </form>

                                @if ($estadoSeleccionado)
                                    <div class="alert alert-info mt-3">
                                        Hay un total de <strong>{{ $totalEstado }}</strong>
                                        personas <strong>{{ str_replace('_', ' ', $estadoSeleccionado) }}</strong>
                                    </div>
                                @else
                                    <div class="alert alert-info mt-3">
                                        Hay un total de <strong>{{ $totalEstado }}</strong> personas registradas
                                    </div>
                                @endif

                            </div>

                            <div class="card-body table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Código</th>
                                            <th>Cédula</th>
                                            <th>Nombre</th>
                                            <th>Género</th>
                                            <th>RH</th>
                                            <th>Estado</th>
                                            <th class="text-end">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($personas as $p)
                                            <tr>
                                                <td>{{ $p->codigo }}</td>
                                                <td>{{ $p->cedula }}</td>
                                                <td>{{ $p->nombres }} {{ $p->apellidos }}</td>
                                                <td>{{ $p->genero ?? '-' }}</td>
                                                <td>{{ $p->rh ?? '-' }}</td>
                                                <td>
                                                    <span
                                                        class="badge bg-{{ $p->estado === 'ACTIVO' ? 'success' : ($p->estado === 'INACTIVO' ? 'secondary' : 'danger') }}">
                                                        {{ str_replace('_', ' ', $p->estado) }}
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <div class="d-grid gap-1 d-md-flex justify-content-end">
                                                        <button class="btn btn-sm btn-outline-primary"
                                                            onclick="abrirEditar({{ $p->id }})">
                                                            Editar
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-warning"
                                                            onclick="abrirEstado({{ $p->id }})">
                                                            Estado
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-secondary"
                                                            onclick="abrirVer({{ $p->id }})">
                                                            Ver
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-4">
                                                    No hay registros
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>

                                <div class="mt-3">
                                    {{ $personas->withQueryString()->links() }}
                                </div>

                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="modalCrear" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <form class="modal-content" id="formCrear">

                <div class="modal-header">
                    <h5 class="modal-title">Agregar persona</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <h6 class="fw-bold mt-2">Datos personales</h6>

                        <div class="col-md-6">
                            <label class="form-label">Nombres</label>
                            <input name="nombres" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Apellidos</label>
                            <input name="apellidos" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Cédula</label>
                            <input name="cedula" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Correo electrónico</label>
                            <input name="correo" type="email" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Fecha nacimiento</label>
                            <input name="fecha_nacimiento" type="date" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Género</label>
                            <select name="genero" class="form-select" required>
                                <option value="">--</option>
                                @foreach ($optGenero as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">RH</label>
                            <select name="rh" class="form-select" required>
                                <option value="">--</option>
                                @foreach ($optRh as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Orientación sexual</label>
                            <select name="orientacion_sexual" class="form-select">
                                <option value="">--</option>
                                @foreach ($optOrientacion as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Número de hijos</label>
                            <input name="numero_hijos" type="number" min="0" class="form-control">
                        </div>

                        <h6 class="fw-bold mt-4">Contacto</h6>

                        <div class="col-md-6">
                            <label class="form-label">Teléfono (personal)</label>
                            <input name="numero_personal" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Celular (emergencia)</label>
                            <input name="numero_emergencia" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Ciudad</label>
                            <select name="ciudad" class="form-select">
                                <option value="">--</option>
                                @foreach ($optCiudad as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Dirección</label>
                            <input name="direccion" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Barrio</label>
                            <input name="barrio" class="form-control">
                        </div>

                        <h6 class="fw-bold mt-4">Seguridad social y dotación</h6>

                        <div class="col-md-4">
                            <label class="form-label">EPS</label>
                            <select name="eps" class="form-select">
                                <option value="">--</option>
                                @foreach ($optEps as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">ARL</label>
                            <select name="arl" class="form-select">
                                <option value="">--</option>
                                @foreach ($optArl as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Pensión</label>
                            <select name="pension" class="form-select">
                                <option value="">--</option>
                                @foreach ($optPension as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Camisa</label>
                            <select name="camisa" class="form-select">
                                <option value="">--</option>
                                @foreach ($optCamisa as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Pantalón</label>
                            <select name="pantalon" class="form-select">
                                <option value="">--</option>
                                @foreach ($optPantalon as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Botas</label>
                            <select name="botas" class="form-select">
                                <option value="">--</option>
                                @foreach ($optBotas as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <h6 class="fw-bold mt-4">Información laboral</h6>

                        <div class="col-md-4">
                            <label class="form-label">Departamento</label>
                            <select name="departamento" class="form-select">
                                <option value="">--</option>
                                @foreach ($optDepartamento as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Área</label>
                            <select name="area" class="form-select">
                                <option value="">--</option>
                                @foreach ($optArea as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Subárea</label>
                            <select name="subarea" class="form-select">
                                <option value="">--</option>
                                @foreach ($optSubarea as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Cargo</label>
                            <select name="cargo" class="form-select">
                                <option value="">--</option>
                                @foreach ($optCargo as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tipo de contrato</label>
                            <input name="tipo_contrato" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Salario</label>
                            <input name="salario" type="number" step="0.01" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Fecha contrato inicial</label>
                            <input name="fecha_contrato_inicial" type="date" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Duración contrato (meses)</label>
                            <select name="duracion_contrato_meses" class="form-select">
                                <option value="">--</option>
                                @foreach ($optDuracionMeses as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Fecha renovación</label>
                            <input name="fecha_renovacion" type="date" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Fecha no renovación</label>
                            <input name="fecha_no_renovacion" type="date" class="form-control">
                        </div>

                        <h6 class="fw-bold mt-4">Información bancaria</h6>

                        <div class="col-md-4">
                            <label class="form-label">Banco</label>
                            <select name="banco" class="form-select">
                                <option value="">--</option>
                                @foreach ($optBanco as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">Número de cuenta</label>
                            <input name="numero_cuenta" class="form-control">
                        </div>

                        <input type="hidden" name="estado" value="ACTIVO">

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Guardar
                    </button>
                </div>

            </form>
        </div>
    </div>

    <div class="modal fade" id="modalEditar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <form class="modal-content" id="formEditar">
                <input type="hidden" id="editId">

                <div class="modal-header">
                    <h5 class="modal-title">Editar persona</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label">Código interno</label>
                            <input id="editCodigo" name="codigo" class="form-control" readonly>
                        </div>

                        <h6 class="fw-bold mt-2">Datos personales</h6>

                        <div class="col-md-6">
                            <label class="form-label">Nombres</label>
                            <input id="editNombres" name="nombres" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Apellidos</label>
                            <input id="editApellidos" name="apellidos" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Cédula</label>
                            <input id="editCedula" name="cedula" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Correo</label>
                            <input id="editCorreo" name="correo" type="email" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Fecha nacimiento</label>
                            <input id="editFecha" name="fecha_nacimiento" type="date" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Género</label>
                            <select id="editGenero" name="genero" class="form-select" required>
                                <option value="">--</option>
                                @foreach ($optGenero as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">RH</label>
                            <select id="editRh" name="rh" class="form-select" required>
                                <option value="">--</option>
                                @foreach ($optRh as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Orientación sexual</label>
                            <select id="editOrientacionSexual" name="orientacion_sexual" class="form-select">
                                <option value="">--</option>
                                @foreach ($optOrientacion as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Número de hijos</label>
                            <input id="editNumeroHijos" name="numero_hijos" type="number" min="0"
                                class="form-control">
                        </div>

                        <h6 class="fw-bold mt-4">Contacto</h6>

                        <div class="col-md-6">
                            <label class="form-label">Teléfono (personal)</label>
                            <input id="editNumeroPersonal" name="numero_personal" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Celular (emergencia)</label>
                            <input id="editNumeroEmergencia" name="numero_emergencia" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Ciudad</label>
                            <select id="editCiudad" name="ciudad" class="form-select">
                                <option value="">--</option>
                                @foreach ($optCiudad as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Dirección</label>
                            <input id="editDireccion" name="direccion" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Barrio</label>
                            <input id="editBarrio" name="barrio" class="form-control">
                        </div>

                        <h6 class="fw-bold mt-4">Seguridad social y dotación</h6>

                        <div class="col-md-4">
                            <label class="form-label">EPS</label>
                            <select id="editEps" name="eps" class="form-select">
                                <option value="">--</option>
                                @foreach ($optEps as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">ARL</label>
                            <select id="editArl" name="arl" class="form-select">
                                <option value="">--</option>
                                @foreach ($optArl as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Pensión</label>
                            <select id="editPension" name="pension" class="form-select">
                                <option value="">--</option>
                                @foreach ($optPension as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Camisa</label>
                            <select id="editCamisa" name="camisa" class="form-select">
                                <option value="">--</option>
                                @foreach ($optCamisa as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Pantalón</label>
                            <select id="editPantalon" name="pantalon" class="form-select">
                                <option value="">--</option>
                                @foreach ($optPantalon as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Botas</label>
                            <select id="editBotas" name="botas" class="form-select">
                                <option value="">--</option>
                                @foreach ($optBotas as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <h6 class="fw-bold mt-4">Información laboral</h6>

                        <div class="col-md-4">
                            <label class="form-label">Departamento</label>
                            <select id="editDepartamento" name="departamento" class="form-select">
                                <option value="">--</option>
                                @foreach ($optDepartamento as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Área</label>
                            <select id="editArea" name="area" class="form-select">
                                <option value="">--</option>
                                @foreach ($optArea as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Subárea</label>
                            <select id="editSubarea" name="subarea" class="form-select">
                                <option value="">--</option>
                                @foreach ($optSubarea as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Cargo</label>
                            <select id="editCargo" name="cargo" class="form-select">
                                <option value="">--</option>
                                @foreach ($optCargo as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tipo de contrato</label>
                            <input id="editTipoContrato" name="tipo_contrato" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Salario</label>
                            <input id="editSalario" name="salario" type="number" step="0.01" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Fecha contrato inicial</label>
                            <input id="editFechaContratoInicial" name="fecha_contrato_inicial" type="date"
                                class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Duración contrato (meses)</label>
                            <select id="editDuracionContratoMeses" name="duracion_contrato_meses" class="form-select">
                                <option value="">--</option>
                                @foreach ($optDuracionMeses as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Fecha renovación</label>
                            <input id="editFechaRenovacion" name="fecha_renovacion" type="date" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Fecha no renovación</label>
                            <input id="editFechaNoRenovacion" name="fecha_no_renovacion" type="date"
                                class="form-control">
                        </div>

                        <h6 class="fw-bold mt-4">Información bancaria</h6>

                        <div class="col-md-4">
                            <label class="form-label">Banco</label>
                            <select id="editBanco" name="banco" class="form-select">
                                <option value="">--</option>
                                @foreach ($optBanco as $o)
                                    <option value="{{ $o }}">{{ $o }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">Número de cuenta</label>
                            <input id="editNumeroCuenta" name="numero_cuenta" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Estado</label>
                            <select id="editEstado" name="estado" class="form-select">
                                <option value="ACTIVO">Activo</option>
                                <option value="INACTIVO">Inactivo</option>
                                <option value="LISTA_NEGRA">Lista negra</option>
                            </select>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Actualizar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalVer" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalle de persona</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-2" id="verBody"></div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEstado" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" id="formEstado">
                <input type="hidden" id="estadoId">

                <div class="modal-header">
                    <h5 class="modal-title">Cambiar estado</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body">
                    <label class="form-label">Estado</label>
                    <select id="estadoSelect" class="form-select" required>
                        <option value="ACTIVO">Activo</option>
                        <option value="INACTIVO">Inactivo</option>
                        <option value="LISTA_NEGRA">Lista negra</option>
                    </select>

                    <div class="mt-3 d-none" id="estadoObsWrap">
                        <label class="form-label">
                            Observación <span class="text-danger">*</span>
                        </label>
                        <textarea id="estadoObservacion" class="form-control" rows="3"
                            placeholder="Escriba la razón del cambio de estado"></textarea>

                    </div>

                    <div class="alert alert-danger d-none mt-3" id="estadoError"></div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning">Actualizar</button>
                </div>
            </form>
        </div>
    </div>

@endsection
