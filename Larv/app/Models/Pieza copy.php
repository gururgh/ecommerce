<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pieza extends Model
{
    use HasFactory;
    protected $table = 'piezas';
    protected $connection = 'mysqlPiezas';

    protected $fillable = [
        'part_number',
        'part_group',
        'description',
        'make',
        'model',
        'year',
        'category',
        'position',
        'quantity',
        'notes',
        'engine_base',
        'region',
        'submodel',
        'aaiabrand_id',
        'acessupplier'
    ];

    protected $casts = [
        'year' => 'integer',
        'quantity' => 'integer'
    ];

    /**
     * Scope para búsqueda general
     */
    public function scopeBuscarGeneral($query, $termino)
    {
        return $query->where('part_number', 'LIKE', "%{$termino}%")
                    ->orWhere('description', 'LIKE', "%{$termino}%")
                    ->orWhere('make', 'LIKE', "%{$termino}%")
                    ->orWhere('model', 'LIKE', "%{$termino}%");
    }

    /**
     * Scope para búsqueda filtrada
     */
    public function scopeBuscarFiltrado($query, $filtros)
    {
        return $query->when(isset($filtros['make']), function ($q) use ($filtros) {
                $q->where('make', $filtros['make']);
            })
            ->when(isset($filtros['model']), function ($q) use ($filtros) {
                $q->where('model', $filtros['model']);
            })
            ->when(isset($filtros['year']), function ($q) use ($filtros) {
                $q->where('year', $filtros['year']);
            })
            ->when(isset($filtros['category']), function ($q) use ($filtros) {
                $q->where('category', $filtros['category']);
            });
    }
}