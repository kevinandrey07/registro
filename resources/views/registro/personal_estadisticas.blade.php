@extends('layouts.app')

@section('title', 'Estadísticas Personal')

@section('content')
    @vite(['resources/css/registro/estadisticas.css', 'resources/js/registro/estadisticas.js'])

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-xl-11">

                <div class="card shadow-sm mb-3">
                    <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h4 class="mb-1">Estadísticas de Personal</h4>
                            <small class="text-muted">Solo estados: ACTIVO e INACTIVO.</small>
                        </div>

                        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalGraficaActivos">
                            <i class="bi bi-bar-chart-fill me-1"></i> Gráfica Activos por mes
                        </button>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-4">
                        <div class="card shadow-sm stat-card">
                            <div class="card-body">
                                <div class="text-muted">Activos</div>
                                <div class="stat-number">{{ (int) ($totales->activos ?? 0) }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="card shadow-sm stat-card">
                            <div class="card-body">
                                <div class="text-muted">Inactivos</div>
                                <div class="stat-number">{{ (int) ($totales->inactivos ?? 0) }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="card shadow-sm stat-card">
                            <div class="card-body">
                                <div class="text-muted">Total (Activos + Inactivos)</div>
                                <div class="stat-number">
                                    {{ (int) ($totales->activos ?? 0) + (int) ($totales->inactivos ?? 0) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-lg-6">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white">
                                <div class="d-flex align-items-center justify-content-between">
                                    <strong>Datos generales ACTIVOS</strong>
                                    <span class="badge bg-success">{{ (int) ($totales->activos ?? 0) }}</span>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="custom-accordion" id="accActivosCustom">
                                    @foreach ($activosBreakdown as $key => $info)
                                        @php $pid = "act_".$key; @endphp

                                        <div class="panel" id="p-{{ $pid }}">
                                            <div class="panel-header" role="button" tabindex="0" aria-expanded="false">
                                                <div class="d-flex align-items-center justify-content-between w-100">
                                                    <span class="panel-title">{{ $info['titulo'] }}</span>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="badge bg-secondary">{{ $info['total'] }}</span>
                                                        <span class="panel-arrow">▾</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="panel-body">
                                                <div class="table-responsive">
                                                    <table class="table table-sm mb-0">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th>Etiqueta</th>
                                                                <th class="text-end">Conteo</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse($info['rows'] as $r)
                                                                <tr>
                                                                    <td>{{ $r->etiqueta }}</td>
                                                                    <td class="text-end">{{ $r->conteo }}</td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="2" class="text-center text-muted py-3">
                                                                        Sin datos
                                                                    </td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                        <tfoot>
                                                            <tr class="table-light">
                                                                <th>Total</th>
                                                                <th class="text-end">{{ $info['total'] }}</th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-6">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white">
                                <div class="d-flex align-items-center justify-content-between">
                                    <strong>Datos generales INACTIVOS</strong>
                                    <span class="badge bg-secondary">{{ (int) ($totales->inactivos ?? 0) }}</span>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="custom-accordion" id="accInactivosCustom">
                                    @foreach ($inactivosBreakdown as $key => $info)
                                        @php $pid = "ina_".$key; @endphp

                                        <div class="panel" id="p-{{ $pid }}">
                                            <div class="panel-header" role="button" tabindex="0" aria-expanded="false">
                                                <div class="d-flex align-items-center justify-content-between w-100">
                                                    <span class="panel-title">{{ $info['titulo'] }}</span>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="badge bg-secondary">{{ $info['total'] }}</span>
                                                        <span class="panel-arrow">▾</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="panel-body">
                                                <div class="table-responsive">
                                                    <table class="table table-sm mb-0">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th>Etiqueta</th>
                                                                <th class="text-end">Conteo</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse($info['rows'] as $r)
                                                                <tr>
                                                                    <td>{{ $r->etiqueta }}</td>
                                                                    <td class="text-end">{{ $r->conteo }}</td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="2" class="text-center text-muted py-3">
                                                                        Sin datos
                                                                    </td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                        <tfoot>
                                                            <tr class="table-light">
                                                                <th>Total</th>
                                                                <th class="text-end">{{ $info['total'] }}</th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="modalGraficaActivos" tabindex="-1" aria-hidden="true"
        data-chart-url="{{ route('personal.stats.chartActivos') }}">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Activos por mes (gráfica)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-2 align-items-end mb-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label">Desde (mes-año)</label>
                            <input type="month" id="chartFrom" class="form-control">
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label">Hasta (mes-año)</label>
                            <input type="month" id="chartTo" class="form-control">
                        </div>

                        <div class="col-12 col-md-4 d-grid">
                            <button class="btn btn-primary" id="btnChartApply">
                                Aplicar filtros
                            </button>
                        </div>

                        <div class="col-12">
                            <small class="text-muted" id="chartRangeLabel"></small>
                        </div>
                    </div>

                    <div class="chart-wrapper">
                        <canvas id="chartActivosCanvas"></canvas>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>

            </div>
        </div>
    </div>
@endsection
