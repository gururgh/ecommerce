<?php

namespace App\Http\Controllers;

use App\Models\Pieza;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PiezaController extends Controller
{
    public function index()
    {
        $marcas = Pieza::obtenerMarcas();
        $categorias = DB::table('repuestos_automotrices')
            ->select('categoria')
            ->whereNotNull('categoria')
            ->where('categoria', '!=', '')
            ->union(
                DB::table('kits_repuestos')
                    ->select('categoria')
                    ->whereNotNull('categoria')
                    ->where('categoria', '!=', '')
            )
            ->distinct()
            ->orderBy('categoria')
            ->pluck('categoria');

        return view('buscador', compact('marcas', 'categorias'));
    }

    public function buscarGeneral(Request $request)
    {
        $request->validate([
            'termino' => 'required|string|min:2|max:100'
        ]);

        $termino = $request->termino;

        // Usar la nueva función de búsqueda unificada
        $resultados = Pieza::buscarEnTodasLasTablas($termino);

        // Agrupar resultados (similar a tu lógica anterior)
        $agrupados = [];

        foreach ($resultados as $pieza) {
            $key = $pieza->marca . '|' . $pieza->numero_parte . '|' . $pieza->descripcion;

            if (!isset($agrupados[$key])) {
                $agrupados[$key] = [
                    'marca' => $pieza->marca,
                    'numero_parte' => $pieza->numero_parte,
                    'descripcion' => $pieza->descripcion,
                    'grupo_parte' => $pieza->grupo_parte ?? $pieza->descripcion,
                    'categoria' => $pieza->categoria,
                    'posicion' => $pieza->posicion,
                    'models' => [],
                    'tipo_motor' => $pieza->tipo_motor,
                    'desplazamiento' => $pieza->desplazamiento
                ];
            }

            // Agregar modelo y años
            $modelKey = $pieza->modelo;

            if (!isset($agrupados[$key]['models'][$modelKey])) {
                $agrupados[$key]['models'][$modelKey] = [
                    'years' => []
                ];
            }

            // Procesar rango de años
            if ($pieza->año_inicial && $pieza->año_final) {
                for ($año = $pieza->año_inicial; $año <= $pieza->año_final; $año++) {
                    $agrupados[$key]['models'][$modelKey]['years'][] = $año;
                }
            } elseif ($pieza->año_inicial) {
                $agrupados[$key]['models'][$modelKey]['years'][] = $pieza->año_inicial;
            }
        }

        // Procesar los años para cada modelo
        foreach ($agrupados as $key => $grupo) {
            foreach ($grupo['models'] as $model => $data) {
                $agrupados[$key]['models'][$model]['years'] = $this->procesarRangoAnos($data['years']);
            }
        }

        $resultadosAgrupados = array_slice(array_values($agrupados), 0, 50);

        return response()->json($resultadosAgrupados);
    }

    // Mantener la misma función helper para rangos de años
    private function procesarRangoAnos($years)
    {
        $yearsUnicos = array_unique($years);
        sort($yearsUnicos);

        if (count($yearsUnicos) === 1) {
            return ['texto' => (string)$yearsUnicos[0], 'rango' => $yearsUnicos];
        }

        $rangos = [];
        $inicio = $yearsUnicos[0];
        $fin = $yearsUnicos[0];

        for ($i = 1; $i < count($yearsUnicos); $i++) {
            if ($yearsUnicos[$i] === $fin + 1) {
                $fin = $yearsUnicos[$i];
            } else {
                if ($inicio === $fin) {
                    $rangos[] = ['inicio' => $inicio, 'fin' => $fin, 'texto' => (string)$inicio];
                } else {
                    $rangos[] = ['inicio' => $inicio, 'fin' => $fin, 'texto' => $inicio . '-' . $fin];
                }
                $inicio = $yearsUnicos[$i];
                $fin = $yearsUnicos[$i];
            }
        }

        // Último rango
        if ($inicio === $fin) {
            $rangos[] = ['inicio' => $inicio, 'fin' => $fin, 'texto' => (string)$inicio];
        } else {
            $rangos[] = ['inicio' => $inicio, 'fin' => $fin, 'texto' => $inicio . '-' . $fin];
        }

        return ['texto' => implode(', ', array_column($rangos, 'texto')), 'rangos' => $rangos];
    }

    public function obtenerDetallesModelo(Request $request)
    {
        $request->validate([
            'marca' => 'required|string',
            'modelo' => 'required|string',
            'numero_parte' => 'required|string'
        ]);

        // Buscar en repuestos_automotrices
        $detalles1 = DB::table('repuestos_automotrices')
            ->where('marca', $request->marca)
            ->where('modelo', $request->modelo)
            ->where('numero_parte', $request->numero_parte)
            ->select('año_inicial', 'año_final', 'posicion', 'tipo_motor', 'desplazamiento');

        // Buscar en kits_repuestos  
        $detalles2 = DB::table('kits_repuestos')
            ->where('marca', $request->marca)
            ->where('modelo', $request->modelo)
            ->where('numero_parte', $request->numero_parte)
            ->select('año_inicial', 'año_final', 'tipo_motor', 'desplazamiento');

        $detalles = $detalles1->union($detalles2)->get();

        return response()->json($detalles);
    }

    public function buscarFiltrado(Request $request)
    {
        $filtros = $request->only(['marca', 'modelo', 'año', 'categoria']);

        // Buscar en repuestos_automotrices
        $query1 = DB::table('repuestos_automotrices')
            ->select(
                'numero_parte',
                'grupo_parte as descripcion',
                'marca',
                'modelo',
                'año_inicial',
                'año_final',
                'categoria',
                'posicion'
            )
            ->when(isset($filtros['marca']), function ($q) use ($filtros) {
                $q->where('marca', $filtros['marca']);
            })
            ->when(isset($filtros['modelo']), function ($q) use ($filtros) {
                $q->where('modelo', $filtros['modelo']);
            })
            ->when(isset($filtros['año']), function ($q) use ($filtros) {
                $q->where('año_inicial', '<=', $filtros['año'])
                    ->where('año_final', '>=', $filtros['año']);
            })
            ->when(isset($filtros['categoria']), function ($q) use ($filtros) {
                $q->where('categoria', $filtros['categoria']);
            });

        // Buscar en kits_repuestos
        $query2 = DB::table('kits_repuestos')
            ->select(
                'numero_parte',
                'descripcion',
                'marca',
                'modelo',
                'año_inicial',
                'año_final',
                'categoria'
            )
            ->when(isset($filtros['marca']), function ($q) use ($filtros) {
                $q->where('marca', $filtros['marca']);
            })
            ->when(isset($filtros['modelo']), function ($q) use ($filtros) {
                $q->where('modelo', $filtros['modelo']);
            })
            ->when(isset($filtros['año']), function ($q) use ($filtros) {
                $q->where('año_inicial', '<=', $filtros['año'])
                    ->where('año_final', '>=', $filtros['año']);
            })
            ->when(isset($filtros['categoria']), function ($q) use ($filtros) {
                $q->where('categoria', $filtros['categoria']);
            });

        $resultados = $query1->union($query2)
            ->orderBy('numero_parte')
            ->orderBy('descripcion')
            ->get();

        return response()->json($resultados);
    }

    public function getModelosPorMarca(Request $request)
    {
        $request->validate([
            'marca' => 'required|string'
        ]);

        $modelos = Pieza::obtenerModelosPorMarca($request->marca);

        return response()->json($modelos);
    }

    public function getAnosPorModelo(Request $request)
    {
        $request->validate([
            'marca' => 'required|string',
            'modelo' => 'required|string'
        ]);

        $anos = Pieza::obtenerAnosPorModelo($request->marca, $request->modelo);

        return response()->json($anos);
    }

    public function autocompletar(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2'
        ]);

        $termino = $request->q;

        $sugerencias1 = DB::table('repuestos_automotrices')
            ->select('numero_parte', 'grupo_parte as descripcion')
            ->where('numero_parte', 'LIKE', "{$termino}%")
            ->orWhere('grupo_parte', 'LIKE', "{$termino}%");

        $sugerencias2 = DB::table('kits_repuestos')
            ->select('numero_parte', 'descripcion')
            ->where('numero_parte', 'LIKE', "{$termino}%")
            ->orWhere('descripcion', 'LIKE', "{$termino}%");

        $sugerencias = $sugerencias1->union($sugerencias2)
            ->distinct()
            ->limit(10)
            ->get();

        return response()->json($sugerencias);
    }

    // Mantener las funciones de PartGroup si las necesitas
    public function buscarPorPartGroup(Request $request)
    {
        $request->validate([
            'part_group' => 'required|string'
        ]);

        $partGroup = $request->part_group;
        $marca = $request->marca ?? null;

        $resultados = DB::table('repuestos_automotrices')
            ->where('grupo_parte', $partGroup)
            ->when($marca, function ($query, $marca) {
                return $query->where('marca', $marca);
            })
            ->orderBy('numero_parte')
            ->orderBy('marca')
            ->orderBy('modelo')
            ->get()
            ->map(function ($pieza) {
                return [
                    'numero_parte' => $pieza->numero_parte,
                    'descripcion' => $pieza->descripcion,
                    'grupo_parte' => $pieza->grupo_parte,
                    'categoria' => $pieza->categoria,
                    'posicion' => $pieza->posicion,
                    'marca' => $pieza->marca,
                    'modelo' => $pieza->modelo,
                    'año_inicial' => $pieza->año_inicial,
                    'año_final' => $pieza->año_final
                ];
            });

        return response()->json($resultados);
    }
}
