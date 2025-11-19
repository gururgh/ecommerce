<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use App\Models\Pieza;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PiezaController extends Controller
{
    //
    public function index()
    {
        $marcas = Pieza::distinct()->pluck('make')->filter()->sort();
        $modelos = Pieza::distinct()->pluck('model')->filter()->sort();
        $anos = Pieza::distinct()->pluck('year')->filter()->sort()->values();
        $categorias = Pieza::distinct()->pluck('category')->filter()->sort();

        return view('buscador', compact('marcas', 'modelos', 'anos', 'categorias'));
    }



    public function buscarGeneral(Request $request)
    {
        $request->validate([
            'termino' => 'required|string|min:2|max:100'
        ]);

        $termino = $request->termino;

        $resultados = Pieza::buscarGeneral($termino)
            ->orderBy('make')
            ->orderBy('model')
            ->orderBy('year')
            ->get();

        // Agrupar por marca y número de pieza
        $agrupados = [];
        
        foreach ($resultados as $pieza) {
            $key = $pieza->Make . '|' . $pieza->part_number . '|' . $pieza->description;
            
            if (!isset($agrupados[$key])) {
                $agrupados[$key] = [
                    'make' => $pieza->Make,
                    'part_number' => $pieza->part_number,
                    'description' => $pieza->description,
                    'part_group' => $pieza->PartGroup,
                    'category' => $pieza->Category,
                    'position' => $pieza->Position,
                    'models' => [], // Ahora agrupamos modelos aquí
                    'min_quantity' => $pieza->quantity,
                    'max_quantity' => $pieza->quantity
                ];
            }

            // Agregar modelo y años
            $modelKey = $pieza->model;
            
            if (!isset($agrupados[$key]['models'][$modelKey])) {
                $agrupados[$key]['models'][$modelKey] = [
                    'years' => [],
                    'min_quantity' => $pieza->quantity,
                    'max_quantity' => $pieza->quantity
                ];
            }

            $agrupados[$key]['models'][$modelKey]['years'][] = $pieza->Year;
            
            // Actualizar cantidades
            if ($pieza->quantity < $agrupados[$key]['models'][$modelKey]['min_quantity']) {
                $agrupados[$key]['models'][$modelKey]['min_quantity'] = $pieza->quantity;
            }
            if ($pieza->quantity > $agrupados[$key]['models'][$modelKey]['max_quantity']) {
                $agrupados[$key]['models'][$modelKey]['max_quantity'] = $pieza->quantity;
            }

            // Actualizar cantidades generales
            if ($pieza->quantity < $agrupados[$key]['min_quantity']) {
                $agrupados[$key]['min_quantity'] = $pieza->quantity;
            }
            if ($pieza->quantity > $agrupados[$key]['max_quantity']) {
                $agrupados[$key]['max_quantity'] = $pieza->quantity;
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

    // Función helper para procesar rangos de años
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
            'make' => 'required|string',
            'model' => 'required|string',
            'part_number' => 'required|string'
        ]);

        $detalles = Pieza::where('make', $request->make)
            ->where('model', $request->model)
            ->where('part_number', $request->part_number)
            ->orderBy('year')
            ->get(['year', 'quantity', 'position', 'notes']);

        return response()->json($detalles);
    }

    /**
     * Búsqueda filtrada avanzada
     */
    public function buscarFiltrado(Request $request)
    {
        $filtros = $request->only(['make', 'model', 'year', 'category']);
        
        $resultados = Pieza::buscarFiltrado($filtros)
            ->orderBy('part_number')
            ->orderBy('description')
            ->get();

        return response()->json($resultados);
    }


    public function getModelosPorMarca(Request $request)
    {
        $request->validate([
            'make' => 'required|string'
        ]);

        $modelos = Pieza::where('make', $request->make)
            ->distinct()
            ->pluck('model')
            ->filter()
            ->sort()
            ->values();

        return response()->json($modelos);
    }


    public function getAnosPorModelo(Request $request)
    {
        $request->validate([
            'make' => 'required|string',
            'model' => 'required|string'
        ]);

        $anos = Pieza::where('make', $request->make)
            ->where('model', $request->model)
            ->distinct()
            ->pluck('year')
            ->filter()
            ->sort()
            ->values();

        return response()->json($anos);
    }

    /**
     * Autocompletado para búsqueda general
     */
    public function autocompletar(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2'
        ]);

        $termino = $request->q;

        $sugerencias = Pieza::where('part_number', 'LIKE', "{$termino}%")
            ->orWhere('description', 'LIKE', "{$termino}%")
            ->select('part_number', 'description')
            ->distinct()
            ->limit(10)
            ->get();

        return response()->json($sugerencias);
    }


public function buscarPorPartGroup(Request $request)
{
    $request->validate([
        'part_group' => 'required|string'
    ]);
    
    $partGroup = $request->part_group;
    $make = $request->make ?? null;
    
    // dd('Llegó al controlador con PartGroup:' .$partGroup);
    $resultados = Pieza::where('PartGroup', $partGroup)
    ->when($make, function ($query, $make) {
        return $query->where('make', $make);
    })
        ->orderBy('part_number')
        ->orderBy('make')
        ->orderBy('model')
        ->orderBy('year')
        ->get()
        ->map(function ($pieza) {
            return [
                'part_number' => $pieza->part_number,
                'description' => $pieza->description,
                'part_group' => $pieza->PartGroup,
                'category' => $pieza->Category,
                'position' => $pieza->Position,
                'make' => $pieza->Make,
                'model' => $pieza->model,
                'year' => $pieza->Year,
                'quantity' => $pieza->quantity
            ];
        });
        // dd($request->all());
    // dd($resultados);
    return response()->json($resultados);
}

public function obtenerDetallesGrupo(Request $request)
{
    $request->validate([
        'part_number' => 'required|string',
        'part_group' => 'required|string'
    ]);

    $detalles = Pieza::where('part_number', $request->part_number)
        ->where('PartGroup', $request->part_group)
        ->orderBy('make')
        ->orderBy('model')
        ->orderBy('year')
        ->get(['make', 'model', 'year', 'quantity', 'position', 'notes']);

    return response()->json($detalles);
}
}
