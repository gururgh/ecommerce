<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Importar CSV - ECOMMERCE</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Importar Archivo CSV</h1>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('import.process') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label for="csv_file" class="block text-sm font-medium text-gray-700 mb-2">
                        Seleccionar archivo CSV
                    </label>
                    <input type="file" name="csv_file" id="csv_file" 
                           accept=".csv,.txt" 
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
                    <p class="mt-1 text-sm text-gray-500">Formatos aceptados: CSV, TXT (Máx. 10MB)</p>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h3 class="font-semibold text-blue-800 mb-2">Requisitos del archivo:</h3>
                    <ul class="text-sm text-blue-700 list-disc list-inside space-y-1">
                        <li>La primera línea debe contener los encabezados de las columnas</li>
                        <li>Encoding recomendado: UTF-8</li>
                        <li>Separador de campos: coma (,)</li>
                    </ul>
                </div>

                <button type="submit" 
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                    Iniciar Importación
                </button>
            </form>

            @if(isset($imported) && isset($skipped))
                <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                    <h3 class="font-semibold text-gray-800">Resultado de la importación:</h3>
                    <p class="text-green-600">✅ {{ $imported }} registros importados correctamente</p>
                    <p class="text-yellow-600">⚠️ {{ $skipped }} registros omitidos</p>
                </div>
            @endif
        </div>
    </div>
</body>
</html>