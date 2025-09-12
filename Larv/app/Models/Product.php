<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'archetype', 'make', 'model', 'year', 'part_number', 'part_group',
        'category', 'description', 'position', 'engine_base', 'region',
        'submodel', 'aaiabrand_id', 'access_supplier', 'aspiration',
        'bed_length', 'bed_type', 'body_num_doors', 'body_type', 'brake_abs',
        'brake_system', 'cylinder_head_type', 'drive_type', 'engine_designation',
        'engine_mfr', 'engine_version', 'engine_vin', 'front_brake_type',
        'front_spring_type', 'fuel_delivery_sub_type', 'fuel_delivery_type',
        'fuel_system_control_type', 'fuel_system_design', 'fuel_type',
        'mfr_body_code', 'notes', 'qualifiers', 'quantity', 'rear_brake_type',
        'rear_spring_type', 'steering_system', 'steering_type', 'transmission_base',
        'transmission_control_type', 'transmission_mfr', 'transmission_mfr_code',
        'transmission_num_speeds', 'transmission_type', 'valves_per_engine',
        'wheel_base'
    ];

    protected $casts = [
        'year' => 'integer',
        'body_num_doors' => 'integer',
        'quantity' => 'integer',
        'transmission_num_speeds' => 'integer',
        'valves_per_engine' => 'integer',
    ];
}