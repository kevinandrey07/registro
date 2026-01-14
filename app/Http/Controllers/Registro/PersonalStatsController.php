<?php

namespace App\Http\Controllers\Registro;

use App\Http\Controllers\Controller;
use App\Models\Personal;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;

class PersonalStatsController extends Controller
{
    public function index()
    {
        $totales = Personal::whereIn('estado', ['ACTIVO', 'INACTIVO'])
            ->selectRaw("SUM(CASE WHEN estado='ACTIVO' THEN 1 ELSE 0 END) as activos")
            ->selectRaw("SUM(CASE WHEN estado='INACTIVO' THEN 1 ELSE 0 END) as inactivos")
            ->first();

        $activosBreakdown = $this->breakdowns('ACTIVO', [
            'genero' => 'Género',
            'eps' => 'Entidad promotora de salud (EPS)',
            'pension' => 'Entidad promotora de pensión',
            'ciudad' => 'Municipio de residencia',
            'arl' => 'ARL',
            'orientacion_sexual' => 'Orientación sexual',
            'departamento' => 'Departamento (trabajo)',
            'area' => 'Área',
            'subarea' => 'Sub-área',
            'cargo' => 'Cargo',
        ]);

        $inactivosBreakdown = $this->breakdowns('INACTIVO', [
            'genero' => 'Género',
            'eps' => 'Entidad promotora de salud (EPS)',
            'pension' => 'Entidad promotora de pensión',
            'arl' => 'ARL',
            'ciudad' => 'Municipio de residencia',
            'departamento' => 'Departamento (trabajo)',
        ]);

        return view('registro.personal_estadisticas', compact(
            'totales',
            'activosBreakdown',
            'inactivosBreakdown'
        ));
    }


    public function chartActivos(Request $request)
    {
        $request->validate([
            'from' => ['nullable', 'date_format:Y-m'],
            'to' => ['nullable', 'date_format:Y-m'],
        ]);

        $toYm = $request->get('to');
        $fromYm = $request->get('from');

        $to = $toYm
            ? Carbon::createFromFormat('Y-m', $toYm)->startOfMonth()
            : now()->startOfMonth();

        $from = $fromYm
            ? Carbon::createFromFormat('Y-m', $fromYm)->startOfMonth()
            : $to->copy()->subMonths(11);

        if ($from->gt($to)) {
            [$from, $to] = [$to, $from];
        }

        $toEnd = $to->copy()->endOfMonth();

        $raw = Personal::where('estado', 'ACTIVO')
            ->whereBetween('created_at', [$from, $toEnd])
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, COUNT(*) as total")
            ->groupBy('ym')
            ->orderBy('ym')
            ->pluck('total', 'ym')
            ->toArray();

        $labels = [];
        $data = [];

        $period = CarbonPeriod::create($from, '1 month', $to);
        foreach ($period as $dt) {
            $ym = $dt->format('Y-m');
            $labels[] = $ym;
            $data[] = (int)($raw[$ym] ?? 0);
        }

        return response()->json([
            'from' => $from->format('Y-m'),
            'to' => $to->format('Y-m'),
            'labels' => $labels,
            'data' => $data,
            'total' => array_sum($data),
        ]);
    }


    private function breakdowns(string $estado, array $fields): array
    {
        $out = [];

        foreach ($fields as $field => $titulo) {
            $fieldSafe = "`{$field}`";
            $etiquetaExpr = "COALESCE(NULLIF(TRIM($fieldSafe), ''), 'N/A')";

            $rows = Personal::where('estado', $estado)
                ->selectRaw("$etiquetaExpr as etiqueta, COUNT(*) as conteo")
                ->groupBy('etiqueta')
                ->orderByDesc('conteo')
                ->get();

            $out[$field] = [
                'titulo' => $titulo,
                'total' => (int)$rows->sum('conteo'),
                'rows' => $rows,
            ];
        }

        return $out;
    }
}
