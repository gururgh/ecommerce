<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Pieza extends Model
{
    use HasFactory;

    // Ya no necesitamos table ni connection específicos
    // Eloquent usará la conexión por defecto

    protected $fillable = [
        'numero_parte',
        'grupo_parte',
        'descripcion',
        'marca',
        'modelo',
        'año_inicial',
        'año_final',
        'categoria',
        'posicion',
        'tipo_motor',
        'desplazamiento',
        'tipo_vehiculo',
        'uso',
        'proveedor_acces'
    ];

    protected $casts = [
        'año_inicial' => 'integer',
        'año_final' => 'integer'
    ];

    /**
     * Scope para búsqueda general en todas las tablas
     */
    public function scopeBuscarGeneral($query, $termino)
    {
        return $query->where('numero_parte', 'LIKE', "%{$termino}%")
            ->orWhere('descripcion', 'LIKE', "%{$termino}%")
            ->orWhere('marca', 'LIKE', "%{$termino}%")
            ->orWhere('modelo', 'LIKE', "%{$termino}%")
            ->orWhere('grupo_parte', 'LIKE', "%{$termino}%");
    }

    /**
     * Scope para búsqueda filtrada
     */
    public function scopeBuscarFiltrado($query, $filtros)
    {
        return $query->when(isset($filtros['marca']), function ($q) use ($filtros) {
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
    }

    /**
     * Búsqueda unificada en todas las tablas de repuestos
     */
    public static function buscarEnTodasLasTablas($termino)
    {
        // Columnas estándar para todas las tablas
        $columnasBase = [
            'numero_parte',
            'descripcion',
            'marca',
            'modelo',
            'año_inicial',
            'año_final',
            'categoria',
            'posicion',
            'tipo_motor',
            'desplazamiento',
            'tipo_vehiculo',
            'uso',
            'fuente' // Para identificar de qué tabla viene
        ];

        // 1. Repuestos automotrices
        $repuestos = DB::connection('mysql')
            ->table('repuestos_automotrices')
            ->select(
                'numero_parte',
                DB::raw('COALESCE(grupo_parte, descripcion) as descripcion'),
                'marca',
                'modelo',
                'año_inicial',
                'año_final',
                'categoria',
                'posicion',
                'tipo_motor',
                'desplazamiento',
                'tipo_vehiculo',
                'uso',
                DB::raw("'repuesto' as fuente")
            )
            ->where(function ($query) use ($termino) {
                $query->where('numero_parte', 'LIKE', "%{$termino}%")
                    ->orWhere('grupo_parte', 'LIKE', "%{$termino}%")
                    ->orWhere('descripcion', 'LIKE', "%{$termino}%")
                    ->orWhere('marca', 'LIKE', "%{$termino}%")
                    ->orWhere('modelo', 'LIKE', "%{$termino}%");
            });

        // 2. Kits de repuestos
        $kits = DB::connection('mysql')
            ->table('kits_repuestos')
            ->select(
                'numero_parte',
                'descripcion',
                'marca',
                'modelo',
                'año_inicial',
                'año_final',
                'categoria',
                DB::raw("'' as posicion"), // No existe en kits
                'tipo_motor',
                'desplazamiento',
                'tipo_vehiculo',
                'uso',
                DB::raw("'kit' as fuente")
            )
            ->where(function ($query) use ($termino) {
                $query->where('numero_parte', 'LIKE', "%{$termino}%")
                    ->orWhere('descripcion', 'LIKE', "%{$termino}%")
                    ->orWhere('marca', 'LIKE', "%{$termino}%")
                    ->orWhere('modelo', 'LIKE', "%{$termino}%");
            });

        // 3. Baterías (opcional - si quieres incluirlas)
        $baterias = DB::connection('mysql')
            ->table('baterias')
            ->select(
                'numero_parte',
                'descripcion',
                'marca',
                'modelo',
                'año_inicial',
                'año_final',
                'categoria',
                DB::raw("'' as posicion"),
                DB::raw("'' as tipo_motor"),
                DB::raw("'' as desplazamiento"),
                'tipo_vehiculo',
                DB::raw("'Automotriz' as uso"),
                DB::raw("'bateria' as fuente")
            )
            ->where(function ($query) use ($termino) {
                $query->where('numero_parte', 'LIKE', "%{$termino}%")
                    ->orWhere('descripcion', 'LIKE', "%{$termino}%")
                    ->orWhere('marca', 'LIKE', "%{$termino}%")
                    ->orWhere('modelo', 'LIKE', "%{$termino}%");
            });

        // Unir todos los resultados
        return $repuestos->union($kits)->union($baterias)->get();
    }

    /**
     * Obtener marcas únicas de todas las tablas
     */
    public static function obtenerMarcas()
    {
        $marcas1 = DB::connection('mysql')
            ->table('repuestos_automotrices')
            ->select('marca')
            ->whereNotNull('marca')
            ->where('marca', '!=', '');

        $marcas2 = DB::connection('mysql')
            ->table('kits_repuestos')
            ->select('marca')
            ->whereNotNull('marca')
            ->where('marca', '!=', '');

        return $marcas1->union($marcas2)
            ->distinct()
            ->orderBy('marca')
            ->pluck('marca');
    }

    /**
     * Obtener modelos por marca
     */
    public static function obtenerModelosPorMarca($marca)
    {
        $modelos1 = DB::table('repuestos_automotrices')
            ->select('modelo')
            ->where('marca', $marca)
            ->whereNotNull('modelo')
            ->where('modelo', '!=', '');

        $modelos2 = DB::table('kits_repuestos')
            ->select('modelo')
            ->where('marca', $marca)
            ->whereNotNull('modelo')
            ->where('modelo', '!=', '');

        return $modelos1->union($modelos2)
            ->distinct()
            ->orderBy('modelo')
            ->pluck('modelo');
    }

    /**
     * Obtener años por marca y modelo
     */
    public static function obtenerAnosPorModelo($marca, $modelo)
    {
        $años = DB::table('repuestos_automotrices')
            ->select('año_inicial', 'año_final')
            ->where('marca', $marca)
            ->where('modelo', $modelo)
            ->whereNotNull('año_inicial')
            ->union(
                DB::table('kits_repuestos')
                    ->select('año_inicial', 'año_final')
                    ->where('marca', $marca)
                    ->where('modelo', $modelo)
                    ->whereNotNull('año_inicial')
            )
            ->get();

        // Procesar rangos de años
        $todosLosAños = [];
        foreach ($años as $rango) {
            if ($rango->año_inicial && $rango->año_final) {
                for ($año = $rango->año_inicial; $año <= $rango->año_final; $año++) {
                    $todosLosAños[] = $año;
                }
            } elseif ($rango->año_inicial) {
                $todosLosAños[] = $rango->año_inicial;
            }
        }

        return collect($todosLosAños)->unique()->sort()->values();
    }
}
