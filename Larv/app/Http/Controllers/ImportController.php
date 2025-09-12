<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use League\Csv\Reader;
use League\Csv\Statement;

class ImportController extends Controller
{
    public function showImportForm()
    {
        return view('import.form');
    }

    public function import(Request $request)
    {
        dd('import');
        // $request->validate([
        //     'csv_file' => 'required|file|mimes:csv,txt|max:10240',
        // ]);

        try {
            $file = $request->file('csv_file');
            $csv = Reader::createFromPath($file->getPathname(), 'r');
            $csv->setHeaderOffset(0);

            $header = $csv->getHeader();
            $records = (new Statement())->process($csv);

            $imported = 0;
            $skipped = 0;

            foreach ($records as $record) {
                try {
                    $productData = $this->mapCsvToProduct($record);
                    Product::create($productData);
                    $imported++;
                } catch (\Exception $e) {
                    $skipped++;
                    Log::error('Error importing record: ' . $e->getMessage(), ['record' => $record]);
                }
            }

            return redirect()->back()->with('success', "Importación completada: $imported registros importados, $skipped omitidos.");

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al procesar el archivo: ' . $e->getMessage());
        }
    }

    private function mapCsvToProduct(array $csvRecord): array
    {
        return [
            'archetype' => $csvRecord['Archetype'] ?? null,
            'make' => $csvRecord['Make'] ?? null,
            'model' => $csvRecord['Model'] ?? null,
            'year' => !empty($csvRecord['Year']) ? (int)$csvRecord['Year'] : null,
            'part_number' => $csvRecord['Part Number'] ?? null,
            'part_group' => $csvRecord['PartGroup'] ?? null,
            'category' => $csvRecord['Category'] ?? null,
            'description' => $csvRecord['Description'] ?? null,
            'position' => $csvRecord['Position'] ?? null,
            'engine_base' => $csvRecord['EngineBase'] ?? null,
            'region' => $csvRecord['Region'] ?? null,
            'submodel' => $csvRecord['Submodel'] ?? null,
            'aaiabrand_id' => $csvRecord['AAIABrandID'] ?? null,
            'access_supplier' => $csvRecord['ACESSupplier'] ?? null,
            'aspiration' => $csvRecord['Aspiration'] ?? null,
            'bed_length' => $csvRecord['BedLength'] ?? null,
            'bed_type' => $csvRecord['BedType'] ?? null,
            'body_num_doors' => !empty($csvRecord['BodyNumDoors']) ? (int)$csvRecord['BodyNumDoors'] : null,
            'body_type' => $csvRecord['BodyType'] ?? null,
            'brake_abs' => $csvRecord['BrakeABS'] ?? null,
            'brake_system' => $csvRecord['BrakeSystem'] ?? null,
            'cylinder_head_type' => $csvRecord['CylinderHeadType'] ?? null,
            'drive_type' => $csvRecord['DriveType'] ?? null,
            'engine_designation' => $csvRecord['EngineDesignation'] ?? null,
            'engine_mfr' => $csvRecord['EngineMfr'] ?? null,
            'engine_version' => $csvRecord['EngineVersion'] ?? null,
            'engine_vin' => $csvRecord['EngineVIN'] ?? null,
            'front_brake_type' => $csvRecord['FrontBrakeType'] ?? null,
            'front_spring_type' => $csvRecord['FrontSpringType'] ?? null,
            'fuel_delivery_sub_type' => $csvRecord['FuelDeliverySubType'] ?? null,
            'fuel_delivery_type' => $csvRecord['FuelDeliveryType'] ?? null,
            'fuel_system_control_type' => $csvRecord['FuelSystemControlType'] ?? null,
            'fuel_system_design' => $csvRecord['FuelSystemDesign'] ?? null,
            'fuel_type' => $csvRecord['FuelType'] ?? null,
            'mfr_body_code' => $csvRecord['MfrBodyCode'] ?? null,
            'notes' => $csvRecord['Notes'] ?? null,
            'qualifiers' => $csvRecord['Qualifiers'] ?? null,
            'quantity' => !empty($csvRecord['Quantity']) ? (int)$csvRecord['Quantity'] : null,
            'rear_brake_type' => $csvRecord['RearBrakeType'] ?? null,
            'rear_spring_type' => $csvRecord['RearSpringType'] ?? null,
            'steering_system' => $csvRecord['SteeringSystem'] ?? null,
            'steering_type' => $csvRecord['SteeringType'] ?? null,
            'transmission_base' => $csvRecord['TransmissionBase'] ?? null,
            'transmission_control_type' => $csvRecord['TransmissionControlType'] ?? null,
            'transmission_mfr' => $csvRecord['TransmissionMfr'] ?? null,
            'transmission_mfr_code' => $csvRecord['TransmissionMfrCode'] ?? null,
            'transmission_num_speeds' => !empty($csvRecord['TransmissionNumSpeeds']) ? (int)$csvRecord['TransmissionNumSpeeds'] : null,
            'transmission_type' => $csvRecord['TransmissionType'] ?? null,
            'valves_per_engine' => !empty($csvRecord['ValvesPerEngine']) ? (int)$csvRecord['ValvesPerEngine'] : null,
            'wheel_base' => $csvRecord['WheelBase'] ?? null,
        ];
    }
}