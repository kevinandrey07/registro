<?php

namespace App\Http\Controllers\Registro;

use App\Http\Controllers\Controller;
use App\Models\Personal;
use Illuminate\Http\Request;

class PersonalController extends Controller
{
    public function index(Request $request)
    {
        $estado = $request->get('estado', 'TODOS');
        $search = $request->get('search');
        $perPage = $request->get('per_page', 10);

        $query = Personal::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('cedula', 'like', "%$search%")
                    ->orWhere('nombres', 'like', "%$search%")
                    ->orWhere('apellidos', 'like', "%$search%");
            });
        }

        if ($estado !== 'TODOS') {
            $query->where('estado', $estado);
        }

        $personas = $query->orderBy('id', 'desc')->paginate($perPage);

        if ($estado === 'TODOS') {
            $totalEstado = Personal::count();
            $estadoSeleccionado = null;
        } else {
            $totalEstado = Personal::where('estado', $estado)->count();
            $estadoSeleccionado = $estado;
        }

        return view('registro.personal', compact(
            'personas',
            'estadoSeleccionado',
            'totalEstado'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate(
            [
                'cedula' => 'required|string|max:30|unique:personal,cedula',
                'nombres' => 'required|string|max:120',
                'apellidos' => 'required|string|max:120',

                'genero' => 'required|in:M,F,Otro',
                'rh' => 'required|in:O+,O-,A+,A-,B+,B-,AB+,AB-',

                'fecha_nacimiento' => 'required|date',

                'numero_personal' => 'required|string|max:30',
                'numero_emergencia' => 'required|string|max:30',

                'correo' => 'required|email|max:190|unique:personal,correo',

                'ciudad' => 'nullable|string|max:80',
                'direccion' => 'nullable|string|max:190',
                'barrio' => 'nullable|string|max:120',

                'numero_hijos' => 'nullable|integer|min:0|max:255',
                'orientacion_sexual' => 'nullable|in:BISEXUAL,HETEROSEXUAL,HOMOSEXUAL,LESBIANA',

                'eps' => 'nullable|string|max:100',
                'arl' => 'nullable|string|max:100',
                'pension' => 'nullable|string|max:100',

                'camisa' => 'nullable|string|max:10',
                'pantalon' => 'nullable|string|max:10',
                'botas' => 'nullable|string|max:10',

                'departamento' => 'nullable|string|max:120',
                'area' => 'nullable|string|max:120',
                'subarea' => 'nullable|string|max:120',
                'cargo' => 'nullable|string|max:120',

                'banco' => 'nullable|string|max:120',
                'numero_cuenta' => 'nullable|string|max:50',

                'salario' => 'nullable|numeric|min:0',
                'tipo_contrato' => 'nullable|string|max:80',
                'fecha_contrato_inicial' => 'nullable|date',
                'duracion_contrato_meses' => 'nullable|integer|min:0|max:10000',

                'fecha_renovacion' => 'nullable|date',
                'fecha_no_renovacion' => 'nullable|date',

                'estado' => 'required|in:ACTIVO,INACTIVO,LISTA_NEGRA',
            ],
            [
                'required' => 'El campo :attribute es obligatorio.',
                'cedula.unique' => 'La cédula ya ha sido utilizada.',
                'correo.unique' => 'El correo ya ha sido utilizado.',
                'correo.email' => 'El correo no tiene un formato válido.',
            ]
        );

        $ultimos4 = substr(preg_replace('/\D/', '', $data['cedula']), -4);
        $data['codigo'] = ((int) $ultimos4) + 2;

        Personal::create($data);

        return response()->json([
            'ok' => true,
            'message' => 'Persona creada correctamente'
        ], 201);
    }

    public function show(Personal $personal)
    {
        return response()->json($personal);
    }

    public function update(Request $request, Personal $personal)
    {
        $data = $request->validate(
            [
                'cedula' => 'required|string|max:30|unique:personal,cedula,' . $personal->id,
                'nombres' => 'required|string|max:120',
                'apellidos' => 'required|string|max:120',

                'genero' => 'required|in:M,F,Otro',
                'rh' => 'required|in:O+,O-,A+,A-,B+,B-,AB+,AB-',

                'fecha_nacimiento' => 'nullable|date',

                'numero_personal' => 'nullable|string|max:30',
                'numero_emergencia' => 'nullable|string|max:30',

                'correo' => 'nullable|email|max:190|unique:personal,correo,' . $personal->id,

                'ciudad' => 'nullable|string|max:80',
                'direccion' => 'nullable|string|max:190',
                'barrio' => 'nullable|string|max:120',

                'numero_hijos' => 'nullable|integer|min:0|max:255',
                'orientacion_sexual' => 'nullable|in:BISEXUAL,HETEROSEXUAL,HOMOSEXUAL,LESBIANA',

                'eps' => 'nullable|string|max:100',
                'arl' => 'nullable|string|max:100',
                'pension' => 'nullable|string|max:100',

                'camisa' => 'nullable|string|max:10',
                'pantalon' => 'nullable|string|max:10',
                'botas' => 'nullable|string|max:10',

                'departamento' => 'nullable|string|max:120',
                'area' => 'nullable|string|max:120',
                'subarea' => 'nullable|string|max:120',
                'cargo' => 'nullable|string|max:120',

                'banco' => 'nullable|string|max:120',
                'numero_cuenta' => 'nullable|string|max:50',

                'salario' => 'nullable|numeric|min:0',
                'tipo_contrato' => 'nullable|string|max:80',
                'fecha_contrato_inicial' => 'nullable|date',
                'duracion_contrato_meses' => 'nullable|integer|min:0|max:10000',

                'fecha_renovacion' => 'nullable|date',
                'fecha_no_renovacion' => 'nullable|date',

                'estado' => 'required|in:ACTIVO,INACTIVO,LISTA_NEGRA',
            ],
            [
                'required' => 'El campo :attribute es obligatorio.',
                'cedula.unique' => 'La cédula ya ha sido utilizada.',
                'correo.unique' => 'El correo ya ha sido utilizado.',
                'correo.email' => 'El correo no tiene un formato válido.',
            ]
        );

        $ultimos4 = substr(preg_replace('/\D/', '', $data['cedula']), -4);
        $data['codigo'] = ((int) $ultimos4) + 2;

        $personal->update($data);

        return response()->json(['ok' => true]);
    }

    public function updateEstado(Request $request, Personal $personal)
    {
        $data = $request->validate(
            [
                'estado' => 'required|in:ACTIVO,INACTIVO,LISTA_NEGRA',

                'estado_observacion' => 'required_unless:estado,ACTIVO|string|min:3|max:2000',
            ],
            [
                'required' => 'El campo :attribute es obligatorio.',
                'estado_observacion.required_unless' => 'La observación es obligatoria si el estado es INACTIVO o LISTA NEGRA.',
                'estado_observacion.min' => 'La observación debe tener al menos :min caracteres.',
            ]
        );

        if ($data['estado'] === 'ACTIVO') {
            $data['estado_observacion'] = null;
        }

        $personal->update([
            'estado' => $data['estado'],
            'estado_observacion' => $data['estado_observacion'],
        ]);

        return response()->json(['ok' => true]);
    }
}
