@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">

    <div class="bg-white rounded-lg shadow-md mb-8">
        <div class="flex items-center justify-between border-b">
            <button id="general-tab" class="tab-button py-4 px-6 font-medium border-b-2 border-blue-600 text-blue-600" onclick="switchTab('general')">
                <i class="fas fa-search mr-2"></i>Búsqueda General
            </button>
            <button id="filtered-tab" class="tab-button py-4 px-6 font-medium border-b-2 border-transparent text-gray-600 hover:text-blue-600" onclick="switchTab('filtered')">
                <i class="fas fa-filter mr-2"></i>Búsqueda Filtrada
            </button>
            <button id="partgroup-tab" class="tab-button py-4 px-6 font-medium border-b-2 border-transparent text-gray-600 hover:text-blue-600" onclick="switchTab('partgroup')">
                <i class="fas fa-layer-group mr-2"></i>Búsqueda por Grupo
            </button>
        </div>

        <div id="general-search" class="tab-content p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Buscar por nombre o número de parte</h2>
            <p class="text-gray-600">Escribe el nombre o número de parte</p>
            
            <div class="relative mb-4 flex items-center">
                <input type="text" id="general-search-input" placeholder="Ej:1513798" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg"
                    >
                <button class="ml-4 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="debounceSearch()">
                    <i class="fas fa-search"></i> Buscar
                </button>
                <div id="autocomplete-results" class="absolute z-10 w-full bg-white border border-gray-300 rounded-lg mt-1 shadow-lg hidden"></div>
            </div>
            
            <div id="general-results" class="mt-6 hidden">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-800">Resultados de búsqueda</h3>
                    <span id="results-count" class="text-sm text-gray-600"></span>
                </div>
                <div id="general-results-container" class="space-y-4 max-h-96 overflow-y-auto"></div>
            </div>
        </div>

        <div id="filtered-search" class="tab-content p-6 hidden">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Búsqueda por filtros</h2>
            <p class="text-gray-600">Selecciona el modelo, año y marca para encontrar piezas específicas</p>
            
            <form id="filtered-search-form" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Marca</label>
                    <select id="make-filter" name="make" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" onchange="cargarModelos()">
                        <option value="">Seleccionar marca</option>
                        @foreach($marcas as $marca)
                            <option value="{{ $marca }}">{{ $marca }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Modelo</label>
                    <select id="model-filter" name="model" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" disabled onchange="cargarAnos()">
                        <option value="">Seleccionar modelo</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Año</label>
                    <select id="year-filter" name="year" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" disabled>
                        <option value="">Seleccionar año</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Categoría (opcional)</label>
                    <select id="category-filter" name="category" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Todas las categorías</option>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria }}">{{ $categoria }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
            
            <button onclick="performFilteredSearch()" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition flex items-center">
                <i class="fas fa-search mr-2"></i>Buscar
            </button>
            
            <div id="filtered-results" class="mt-6 hidden">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-800">Resultados de búsqueda</h3>
                    <span id="filtered-results-count" class="text-sm text-gray-600"></span>
                </div>
                <div id="filtered-results-container" class="space-y-4 max-h-96 overflow-y-auto"></div>
            </div>
        </div>

         <!-- <div id="partgroup-search" class="tab-content p-6 hidden">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Buscar por Grupo de Piezas</h2>
            <p class="text-gray-600">Selecciona un sistema y subgrupo para encontrar piezas específicas</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sistema Principal</label>
                    <select id="sistema-filter" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" onchange="cargarSubgrupos()">
                        <option value="">Seleccionar sistema</option>
                        <option value="electrico">⚡ Sistema Eléctrico</option>
                        <option value="iluminacion">💡 Sistema de Iluminación</option>
                        <option value="mecanico">🔧 Sistema Mecánico</option>
                        <option value="varios">🔩 Componentes Varios</option>
                        <option value="especial">🌍 Categoría Especial</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Subgrupo</label>
                    <select id="subgrupo-filter" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" disabled>
                        <option value="">Seleccionar subgrupo</option>
                    </select>
                </div>
            </div>
            
            <button onclick="performPartGroupSearch()" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition flex items-center">
                <i class="fas fa-search mr-2"></i>Buscar por Grupo
            </button>
            
            <div id="partgroup-results" class="mt-6 hidden">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-800">Resultados de búsqueda</h3>
                    <span id="partgroup-results-count" class="text-sm text-gray-600"></span>
                </div>
                <div id="partgroup-results-container" class="space-y-4 max-h-96 overflow-y-auto"></div>
            </div>
        </div> -->
        <div id="partgroup-search" class="tab-content p-6 hidden">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Buscar por Grupo de Piezas</h2>
            <p class="text-gray-600">Selecciona un grupo de partes para encontrar piezas específicas</p>
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Grupo de Partes</label>
                <select id="partgroup-filter" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Seleccionar grupo</option>
                    <!-- Los grupos se cargarán dinámicamente -->
                </select>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Subgrupo</label>
                    <select id="subgrupo-filter" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" disabled>
                        <option value="">Seleccionar subgrupo</option>
                    </select>
                </div>
            </div>
            
            <button onclick="performPartGroupSearch()" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition flex items-center">
                <i class="fas fa-search mr-2"></i>Buscar por Grupo
            </button>
            
            <div id="partgroup-results" class="mt-6 hidden">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-800">Resultados de búsqueda</h3>
                    <span id="partgroup-results-count" class="text-sm text-gray-600"></span>
                </div>
                <div id="partgroup-results-container" class="space-y-4 max-h-96 overflow-y-auto"></div>
            </div>
        </div> 
    </div>

<script>

    const partGroups = [
    {code: 'PL45', name: 'Suspensión y Dirección', icon: 'fas fa-car-crash'},
    {code: 'PL58', name: 'Dirección Hidráulica', icon: 'fas fa-steering-wheel'},
    {code: 'PL16', name: 'Cableado y Conectores', icon: 'fas fa-plug'},
    {code: 'PL15', name: 'Sensores y Módulos de Control', icon: 'fas fa-microchip'},
    {code: 'PL21', name: 'Sistema de Emisiones y Combustible', icon: 'fas fa-smog'},
    {code: 'PL55', name: 'Iluminación y Relés', icon: 'fas fa-lightbulb'},
    {code: 'PL01', name: 'Componentes Eléctricos Varios', icon: 'fas fa-bolt'},
    {code: 'PL41', name: 'Sistema de Encendido', icon: 'fas fa-fire'},
    {code: 'PL42', name: 'Filtros de Aceite', icon: 'fas fa-filter'},
    {code: 'PL14', name: 'Sistema de Frenos', icon: 'fas fa-stop-circle'},
    {code: 'PL17', name: 'Frenos ABS', icon: 'fas fa-exclamation-triangle'},
    {code: 'PL08', name: 'Sistema de Limpiaparabrisas', icon: 'fas fa-cloud-rain'},
    {code: 'PL02', name: 'Rodamientos y Sellos', icon: 'fas fa-cog'},
    {code: 'PL04', name: 'Sistema de Enfriamiento', icon: 'fas fa-fan'},
    {code: 'PL05', name: 'Amortiguadores y Suspensión', icon: 'fas fa-car-side'},
    {code: 'PL07', name: 'Baterías y Componentes', icon: 'fas fa-battery-full'},
    {code: 'PL09', name: 'Estabilizadores y Amortiguadores', icon: 'fas fa-balance-scale'},
    {code: 'PL11', name: 'Vidrios y Ventanas', icon: 'fas fa-window-maximize'},
    {code: 'PL13', name: 'Sellos y Tapas', icon: 'fas fa-box'},
    {code: 'PL18', name: 'Techos y Liftgates', icon: 'fas fa-car'},
    {code: 'PL19', name: 'Tanque de Combustible', icon: 'fas fa-gas-pump'},
    {code: 'PL20', name: 'Bisagras', icon: 'fas fa-door-open'},
    {code: 'PL23', name: 'Cerraduras y Seguridad', icon: 'fas fa-lock'},
    {code: 'PL25', name: 'Bombas de Agua', icon: 'fas fa-tint'},
    {code: 'PL26', name: 'Bombas de Agua', icon: 'fas fa-tint'},
    {code: 'PL27', name: 'Sistema de Audio y Electrónica', icon: 'fas fa-music'},
    {code: 'PL30', name: 'Interruptores y Palancas', icon: 'fas fa-toggle-on'},
    {code: 'PL31', name: 'Alternadores y Arranques', icon: 'fas fa-bolt'},
    {code: 'PL32', name: 'Accesorios Exteriores', icon: 'fas fa-car'},
    {code: 'PL33', name: 'Alternadores y Arranques', icon: 'fas fa-bolt'},
    {code: 'PL35', name: 'Correas y Tensores', icon: 'fas fa-link'},
    {code: 'PL36', name: 'Ejes y Transmisión', icon: 'fas fa-cogs'},
    {code: 'PL37', name: 'Transmisión y Embrague', icon: 'fas fa-cog'},
    {code: 'PL43', name: 'Bombas de Combustible', icon: 'fas fa-gas-pump'},
    {code: 'PL44', name: 'Hubs y Rotores', icon: 'fas fa-cog'},
    {code: 'PL47', name: 'Filtros de Combustible', icon: 'fas fa-filter'},
    {code: 'PL48', name: 'Filtros de Aire', icon: 'fas fa-wind'},
    {code: 'PL50', name: 'Filtros de Transmisión', icon: 'fas fa-filter'},
    {code: 'PL51', name: 'Componentes de Motor', icon: 'fas fa-engine'},
    {code: 'PL56', name: 'Sensores de Luz', icon: 'fas fa-lightbulb'},
    {code: 'PL59', name: 'Hardware Varios', icon: 'fas fa-tools'},
    {code: 'International Exclusive', name: 'Mantenimiento Internacional', icon: 'fas fa-globe'}
];

function cargarPartGroups() {
    const select = document.getElementById('partgroup-filter');
    
    // Ordenar por nombre para mejor usabilidad
    partGroups.sort((a, b) => a.name.localeCompare(b.name));
    
    partGroups.forEach(group => {
        const option = document.createElement('option');
        option.value = group.code;
        option.textContent = `${group.code} - ${group.name}`;
        select.appendChild(option);
    });
}

// Llamar al cargar la página
window.addEventListener('load', cargarPartGroups);

async function performPartGroupSearch() {
    const partGroup = document.getElementById('partgroup-filter').value;
    
    if (!partGroup) {
        alert('Por favor, selecciona un grupo para buscar');
        return;
    }
    
    try {
        mostrarLoader();
        
        const response = await fetch('{{ route("api.buscar.partgroup") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ part_group: partGroup })
        });
        
        const data = await response.json();
        displayPartGroupResults(data, partGroup);
    } catch (error) {
        console.error('Error en la búsqueda por grupo:', error);
        mostrarError('Error al realizar la búsqueda por grupo');
    } finally {
        ocultarLoader();
    }
}

function displayPartGroupResults(results, partGroupCode) {
    const container = document.getElementById('partgroup-results-container');
    const resultsCount = document.getElementById('partgroup-results-count');
    
    container.innerHTML = '';
    
    // Encontrar el nombre del grupo seleccionado
    const grupoSeleccionado = partGroups.find(g => g.code === partGroupCode);
    const nombreGrupo = grupoSeleccionado ? grupoSeleccionado.name : partGroupCode;
    
    if (results.length === 0) {
        container.innerHTML = `
            <div class="text-center py-8">
                <i class="fas fa-search fa-3x text-gray-300 mb-4"></i>
                <p class="text-gray-500">No se encontraron piezas para el grupo ${nombreGrupo}</p>
            </div>
        `;
        resultsCount.textContent = '0 resultados';
    } else {
        resultsCount.textContent = `${results.length} pieza(s) encontrada(s) en ${nombreGrupo}`;
        
        // Agrupar por número de parte para evitar duplicados
        const piezasAgrupadas = {};
        
        results.forEach(pieza => {
            const key = pieza.part_number;
            if (!piezasAgrupadas[key]) {
                piezasAgrupadas[key] = {
                    ...pieza,
                    modelos: [],
                    años: new Set(),
                    cantidad_total: 0
                };
            }
            
            piezasAgrupadas[key].modelos.push(`${pieza.make} ${pieza.model}`);
            piezasAgrupadas[key].años.add(pieza.year);
            piezasAgrupadas[key].cantidad_total += pieza.quantity;
        });
        
        // Mostrar piezas agrupadas
        Object.values(piezasAgrupadas).forEach(pieza => {
            const añosArray = Array.from(pieza.años).sort();
            const añosTexto = añosArray.length > 3 ? 
                `${añosArray[0]}-${añosArray[añosArray.length - 1]}` : 
                añosArray.join(', ');
            
            const partElement = document.createElement('div');
            partElement.className = 'bg-white p-4 rounded-lg border border-gray-200 hover:shadow-md transition';
            
            partElement.innerHTML = `
                <div class="flex justify-between items-start mb-3">
                    <div class="flex-1">
                        <h4 class="font-medium text-lg text-gray-800 mb-1">${pieza.description}</h4>
                        <p class="text-gray-600 text-sm mb-2">
                            Número: <span class="font-mono bg-gray-100 px-2 py-1 rounded">${pieza.part_number}</span> 
                            | Grupo: ${pieza.part_group}
                        </p>
                        <p class="text-gray-600 text-sm">
                            Categoría: ${pieza.category || 'N/A'} 
                            | Posición: ${pieza.position || 'N/A'}
                        </p>
                    </div>
                    <span class="bg-blue-100 text-blue-600 text-sm font-medium px-3 py-1 rounded ml-4 whitespace-nowrap">
                        ${pieza.cantidad_total} disponibles
                    </span>
                </div>
                
                <div class="pt-3 border-t border-gray-200">
                    <p class="text-sm text-gray-600 mb-2">
                        <i class="fas fa-car mr-1"></i>
                        <span class="font-medium">${pieza.modelos.slice(0, 3).join(', ')}${pieza.modelos.length > 3 ? '...' : ''}</span>
                    </p>
                    <p class="text-sm text-blue-600 font-medium">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        Años: ${añosTexto}
                    </p>
                    <p class="text-sm text-gray-500 mt-1">
                        ${pieza.modelos.length} modelo(s) compatible(s)
                    </p>
                </div>
                
                <div class="mt-3 flex justify-end">
                    <button onclick="verDetallesGrupo('${pieza.part_number}', '${partGroupCode}')" 
                            class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center">
                        <i class="fas fa-list mr-1"></i>
                        Ver todos los modelos
                    </button>
                </div>
            `;
            
            container.appendChild(partElement);
        });
    }
    
    document.getElementById('partgroup-results').classList.remove('hidden');
}
async function verDetallesGrupo(partNumber, partGroup) {
    try {
        mostrarLoader();
        
        const response = await fetch('{{ route("api.obtener.detalles.grupo") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ 
                part_number: partNumber,
                part_group: partGroup 
            })
        });
        
        const detalles = await response.json();
        mostrarModalDetallesGrupo(partNumber, partGroup, detalles);
        
    } catch (error) {
        console.error('Error al obtener detalles del grupo:', error);
        mostrarError('No se pudieron cargar los detalles. Intenta nuevamente.');
    } finally {
        ocultarLoader();
    }
}

//     const subgruposPorSistema = {
//     electrico: [
//         {value: 'PL02', label: 'PL02 - Fusibles y Relés'},
//         {value: 'PL04', label: 'PL04 - Alternadores y Generadores'},
//         {value: 'PL05', label: 'PL05 - Arranques y Motores de Arranque'},
//         {value: 'PL07', label: 'PL07 - Cableado Principal'},
//         {value: 'PL08', label: 'PL08 - Distribuidores y Bobinas'},
//         {value: 'PL09', label: 'PL09 - Reguladores de Voltaje'},
//         {value: 'PL11', label: 'PL11 - Sistemas de Carga'},
//         {value: 'PL13', label: 'PL13 - Conexiones y Terminales'},
//         {value: 'PL14', label: 'PL14 - Módulos de Control'},
//         {value: 'PL15', label: 'PL15 - Sensores Eléctricos'},
//         {value: 'PL16', label: 'PL16 - Cableado de Batería'},
//         {value: 'PL17', label: 'PL17 - Sistemas de Tierra/Earth'},
//         {value: 'PL18', label: 'PL18 - Harness Principal'},
//         {value: 'PL19', label: 'PL19 - Sub-Harnesses'}
//     ],
//     iluminacion: [
//         {value: 'PL20', label: 'PL20 - Faros Delanteros'},
//         {value: 'PL21', label: 'PL21 - Luces Traseras'},
//         {value: 'PL23', label: 'PL23 - Luces de Niebla'},
//         {value: 'PL25', label: 'PL25 - Luces de Señal'},
//         {value: 'PL26', label: 'PL26 - Luces Interiores'},
//         {value: 'PL27', label: 'PL27 - Luces de Tablero'},
//         {value: 'PL30', label: 'PL30 - Sistemas de Alumbrado'},
//         {value: 'PL31', label: 'PL31 - Lámparas y Bulbos'},
//         {value: 'PL32', label: 'PL32 - Reflectores y Proyectores'},
//         {value: 'PL33', label: 'PL33 - Sistemas de Iluminación LED'},
//         {value: 'PL35', label: 'PL35 - Luces de Emergencia'},
//         {value: 'PL36', label: 'PL36 - Iluminación de Placa'},
//         {value: 'PL37', label: 'PL37 - Luces de Cortesía'}
//     ],
//     mecanico: [
//         {value: 'PL41', label: 'PL41 - Sistema de Frenos'},
//         {value: 'PL42', label: 'PL42 - Sistema de Dirección'},
//         {value: 'PL43', label: 'PL43 - Sistema de Suspensión'},
//         {value: 'PL44', label: 'PL44 - Sistema de Transmisión'},
//         {value: 'PL45', label: 'PL45 - Sistema de Escape'},
//         {value: 'PL47', label: 'PL47 - Sistema de Combustible'},
//         {value: 'PL48', label: 'PL48 - Sistema de Refrigeración'},
//         {value: 'PL50', label: 'PL50 - Sistema de Lubricación'},
//         {value: 'PL51', label: 'PL51 - Sistema de Embrague'},
//         {value: 'PL55', label: 'PL55 - Bulbos de Iluminación Exterior'},
//         {value: 'PL56', label: 'PL56 - Sistema de Airbag'},
//         {value: 'PL58', label: 'PL58 - Sistema de Air Acondicionado'},
//         {value: 'PL59', label: 'PL59 - Sistema de Calefacción'}
//     ],
//     varios: [
//         {value: 'PL01', label: 'PL01 - Componentes Básicos/Genéricos'}
//     ],
//     especial: [
//         {value: 'International Exclusive', label: 'International Exclusive - Partes internacionales'}
//     ]
// };

function cargarSubgrupos() {
    const sistema = document.getElementById('sistema-filter').value;
    const subgrupoSelect = document.getElementById('subgrupo-filter');
    
    subgrupoSelect.innerHTML = '<option value="">Seleccionar subgrupo</option>';
    
    if (sistema && subgruposPorSistema[sistema]) {
        subgruposPorSistema[sistema].forEach(subgrupo => {
            subgrupoSelect.innerHTML += `<option value="${subgrupo.value}">${subgrupo.label}</option>`;
        });
        subgrupoSelect.disabled = false;
    } else {
        subgrupoSelect.disabled = true;
    }
}

async function performPartGroupSearch() {
    const partGroup = document.getElementById('subgrupo-filter').value;
    
    if (!partGroup) {
        alert('Por favor, selecciona un subgrupo para buscar');
        return;
    }
    
    try {
        const response = await fetch('{{ route("api.buscar.partgroup") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ part_group: partGroup })
        });
        
        const data = await response.json();
        displayPartGroupResults(data);
    } catch (error) {
        console.error('Error en la búsqueda por grupo:', error);
        mostrarError('Error al realizar la búsqueda por grupo');
    }
}

// Función para mostrar resultados de búsqueda por grupo
function displayPartGroupResults(results) {
    const container = document.getElementById('partgroup-results-container');
    const resultsCount = document.getElementById('partgroup-results-count');
    
    container.innerHTML = '';
    
    if (results.length === 0) {
        container.innerHTML = `
            <div class="text-center py-8">
                <i class="fas fa-search fa-3x text-gray-300 mb-4"></i>
                <p class="text-gray-500">No se encontraron piezas para este grupo</p>
            </div>
        `;
        resultsCount.textContent = '0 resultados';
    } else {
        resultsCount.textContent = `${results.length} pieza(s) encontrada(s)`;
        
        results.forEach(pieza => {
            const partElement = document.createElement('div');
            partElement.className = 'bg-gray-50 p-4 rounded-lg border border-gray-200 hover:shadow-md transition';
            
            partElement.innerHTML = `
                <div class="flex justify-between items-start mb-3">
                    <div class="flex-1">
                        <h4 class="font-medium text-lg text-gray-800 mb-1">${pieza.description}</h4>
                        <p class="text-gray-600 text-sm mb-2">
                            Número: <span class="font-mono bg-gray-100 px-1 py-0.5 rounded">${pieza.part_number}</span> 
                            | Grupo: ${pieza.part_group || 'N/A'}
                        </p>
                        <p class="text-gray-600 text-sm">
                            Categoría: ${pieza.category || 'N/A'} 
                            | Posición: ${pieza.position || 'N/A'}
                        </p>
                    </div>
                    <span class="bg-blue-100 text-blue-600 text-xs font-medium px-2 py-1 rounded ml-4 whitespace-nowrap">
                        ${pieza.quantity} disponibles
                    </span>
                </div>
                
                <div class="pt-3 border-t border-gray-200">
                    <p class="text-sm text-gray-600 mb-2">
                        <i class="fas fa-car mr-1"></i>
                        <span class="font-medium">${pieza.make} ${pieza.model}</span>
                    </p>
                    <p class="text-sm text-blue-600 font-medium">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        Año: ${pieza.year}
                    </p>
                </div>
                
                <div class="mt-3 flex justify-end">
                    <button onclick="verDetalles('${pieza.make}', '${pieza.model}', '${pieza.part_number}')" 
                            class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center">
                        <i class="fas fa-list mr-1"></i>
                        Ver detalles
                    </button>
                </div>
            `;
            
            container.appendChild(partElement);
        });
    }
    
    document.getElementById('partgroup-results').classList.remove('hidden');
}

// ************************************************************************************************


let searchTimeout = null;
function switchTab(tabName) {
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.add('hidden');
    });
    
    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('border-blue-600', 'text-blue-600');
        button.classList.add('border-transparent', 'text-gray-600');
    });
    
    document.getElementById(`${tabName}-search`).classList.remove('hidden');
    document.getElementById(`${tabName}-tab`).classList.add('border-blue-600', 'text-blue-600');
    document.getElementById(`${tabName}-tab`).classList.remove('border-transparent', 'text-gray-600');
    
    // if (tabName === 'general') {
    //     document.getElementById('filtered-results').classList.add('hidden');
    // } else {
    //     document.getElementById('general-results').classList.add('hidden');
    // }
    if (tabName === 'general') {
        document.getElementById('filtered-results').classList.add('hidden');
        document.getElementById('partgroup-results').classList.add('hidden');
    } else if (tabName === 'filtered') {
        document.getElementById('general-results').classList.add('hidden');
        document.getElementById('partgroup-results').classList.add('hidden');
    } else if (tabName === 'partgroup') {
        document.getElementById('general-results').classList.add('hidden');
        document.getElementById('filtered-results').classList.add('hidden');
    }
}

function debounceSearch() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(performGeneralSearch, 300);
}


async function performGeneralSearch() {
    const searchTerm = document.getElementById('general-search-input').value.trim();
    
    if (searchTerm.length < 2) {
        document.getElementById('general-results').classList.add('hidden');
        document.getElementById('autocomplete-results').classList.add('hidden');
        return;
    }
    
    try {
        const response = await fetch('{{ route("api.buscar.general") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ termino: searchTerm })
        });
        
        const data = await response.json();
        displayGeneralResults(data);
    } catch (error) {
        console.error('Error en la búsqueda:', error);
    }
}


function displayGeneralResults_eliminar(results) {
    const container = document.getElementById('general-results-container');
    const resultsCount = document.getElementById('results-count');
    
    container.innerHTML = '';
    
    if (results.length === 0) {
        container.innerHTML = `
            <div class="text-center py-8">
                <i class="fas fa-search fa-3x text-gray-300 mb-4"></i>
                <p class="text-gray-500">No se encontraron resultados</p>
            </div>
        `;
        resultsCount.textContent = '0 resultados';
    } else {
        resultsCount.textContent = `${results.length} modelo(s) encontrado(s)`;
        
        results.forEach(grupo => {
            const partElement = document.createElement('div');
            partElement.className = 'bg-gray-50 p-4 rounded-lg border border-gray-200 hover:shadow-md transition';
            
            const añosUnicos = [...new Set(grupo.years)].sort();
            let añosTexto = '';
            
            if (añosUnicos.length === 1) {
                añosTexto = `Año: ${añosUnicos[0]}`;
            } else {

                const rangos = [];
                let inicio = añosUnicos[0];
                let fin = añosUnicos[0];
                
                for (let i = 1; i < añosUnicos.length; i++) {
                    if (añosUnicos[i] === fin + 1) {
                        fin = añosUnicos[i];
                    } else {
                        if (inicio === fin) {
                            rangos.push(`${inicio}`);
                        } else {
                            rangos.push(`${inicio}-${fin}`);
                        }
                        inicio = añosUnicos[i];
                        fin = añosUnicos[i];
                    }
                }

                if (inicio === fin) {
                    rangos.push(`${inicio}`);
                } else {
                    rangos.push(`${inicio}-${fin}`);
                }
                
                añosTexto = `Años: ${rangos.join(', ')}`;
            }

            let cantidadTexto = '';
            if (grupo.min_quantity === grupo.max_quantity) {
                cantidadTexto = `${grupo.min_quantity} disponibles`;
            } else {
                cantidadTexto = `${grupo.min_quantity}-${grupo.max_quantity} disponibles`;
            }
            
            partElement.innerHTML = `
                <div class="flex justify-between items-start mb-3">
                    <div class="flex-1">
                        <h4 class="font-medium text-lg text-gray-800 mb-1">${grupo.description}</h4>
                        <p class="text-gray-600 text-sm mb-2">
                            Número: <span class="font-mono bg-gray-100 px-1 py-0.5 rounded">${grupo.part_number}</span> 
                            | Grupo: ${grupo.part_group || 'N/A'}
                        </p>
                        <p class="text-gray-600 text-sm">
                            Categoría: ${grupo.category || 'N/A'} 
                            | Posición: ${grupo.position || 'N/A'}
                        </p>
                    </div>
                    <span class="bg-blue-100 text-blue-600 text-xs font-medium px-2 py-1 rounded ml-4 whitespace-nowrap">
                        ${cantidadTexto}
                    </span>
                </div>
                
                <div class="pt-3 border-t border-gray-200">
                    <p class="text-sm text-gray-600 mb-2">
                        <i class="fas fa-car mr-1"></i>
                        <span class="font-medium">${grupo.make} ${grupo.model}</span>
                    </p>
                    <p class="text-sm text-blue-600 font-medium">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        ${añosTexto}
                    </p>
                </div>
                
                <div class="mt-3 flex justify-end">
                    <button onclick="verDetalles('${grupo.make}', '${grupo.model}', '${grupo.part_number}')" 
                            class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center">
                        <i class="fas fa-list mr-1"></i>
                        Años
                    </button>
                </div>
            `;
            
            container.appendChild(partElement);
        });
    }
    
    document.getElementById('general-results').classList.remove('hidden');
}

// function displayGeneralResults(results) {
//     console.log(results);
//     const container = document.getElementById('general-results-container');
//     const resultsCount = document.getElementById('results-count');
    
//     container.innerHTML = '';
    
//     if (results.length === 0) {
//         container.innerHTML = `
//             <div class="text-center py-8">
//                 <i class="fas fa-search fa-3x text-gray-300 mb-4"></i>
//                 <p class="text-gray-500">No se encontraron resultados</p>
//             </div>
//         `;
//         resultsCount.textContent = '0 resultados';
//     } else {
//         resultsCount.textContent = `${results.length} pieza(s) encontrada(s)`;
        
//         results.forEach(grupo => {
//             const partElement = document.createElement('div');
//             partElement.className = 'bg-white p-6 rounded-lg border border-gray-200 hover:shadow-md transition mb-6';
            
//             // Formatear cantidad
//             let cantidadTexto = 'Disponibilidad variada';
//             if (grupo.min_quantity !== null && grupo.max_quantity !== null) {
//                 if (grupo.min_quantity === grupo.max_quantity) {
//                     cantidadTexto = `${grupo.min_quantity} disponibles`;
//                 } else {
//                     cantidadTexto = `${grupo.min_quantity}-${grupo.max_quantity} disponibles`;
//                 }
//             }
            
//             partElement.innerHTML = `
//                 <div class="flex justify-between items-start mb-4">
//                     <div class="flex-1">
//                         <h4 class="font-medium text-xl text-gray-800 mb-2">${grupo.description}</h4>
//                         <div class="flex flex-wrap gap-4 text-sm text-gray-600 mb-3">
//                             <span class="font-mono bg-gray-100 px-2 py-1 rounded">#${grupo.part_number}</span>
//                             <span>Grupo: ${grupo.part_group || 'N/A'}</span>
//                             <span>Categoría: ${grupo.category || 'N/A'}</span>
//                             <span>Posición: ${grupo.position || 'N/A'}</span>
//                         </div>
//                     </div>
//                     <span class="bg-blue-100 text-blue-600 text-sm font-medium px-3 py-1 rounded ml-4 whitespace-nowrap">
//                         ${cantidadTexto}
//                     </span>
//                 </div>
                
//                 <div class="border-t border-gray-200 pt-4">
//                     <h5 class="font-semibold text-gray-700 mb-3 flex items-center">
//                         <i class="fas fa-car mr-2"></i>
//                         ${grupo.make} - Modelos Compatibles
//                     </h5>
                    
//                     <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="modelos-${grupo.part_number}">
//                         <!-- Los modelos se insertarán aquí -->
//                     </div>
//                 </div>
//             `;
            
//             container.appendChild(partElement);
            
//             // Insertar los modelos
//             const modelosContainer = document.getElementById(`modelos-${grupo.part_number}`);
//             Object.entries(grupo.models).forEach(([model, data]) => {
//                 const modelElement = document.createElement('div');
//                 modelElement.className = 'bg-gray-50 p-3 rounded border border-gray-200';
                
//                 let modelCantidad = '';
//                 if (data.min_quantity !== null && data.max_quantity !== null) {
//                     if (data.min_quantity === data.max_quantity) {
//                         modelCantidad = `<span class="bg-green-100 text-green-600 text-xs px-2 py-1 rounded ml-2">${data.min_quantity} disp.</span>`;
//                     } else {
//                         modelCantidad = `<span class="bg-orange-100 text-orange-600 text-xs px-2 py-1 rounded ml-2">${data.min_quantity}-${data.max_quantity} disp.</span>`;
//                     }
//                 }
                
//                 modelElement.innerHTML = `
//                     <div class="flex justify-between items-start mb-2">
//                         <h6 class="font-medium text-gray-800">${model}</h6>
//                         ${modelCantidad}
//                     </div>
//                     <p class="text-sm text-blue-600">
//                         <i class="fas fa-calendar-alt mr-1"></i>
//                         ${data.years.texto}
//                     </p>
//                     <div class="mt-2 text-right">
//                         <button onclick="verDetallesModelo('${grupo.make}', '${model}', '${grupo.part_number}')" 
//                                 class="text-blue-600 hover:text-blue-800 text-xs font-medium">
//                             Ver detalles
//                         </button>
//                     </div>
//                 `;
                
//                 modelosContainer.appendChild(modelElement);
//             });
//         });
//     }
    
//     document.getElementById('general-results').classList.remove('hidden');
// }
function displayGeneralResults(results) {
    console.log('Resultados recibidos:', results);
    const container = document.getElementById('general-results-container');
    const resultsCount = document.getElementById('results-count');
    
    container.innerHTML = '';
    
    if (!results || results.length === 0) {
        container.innerHTML = `
            <div class="text-center py-8">
                <i class="fas fa-search fa-3x text-gray-300 mb-4"></i>
                <p class="text-gray-500">No se encontraron resultados</p>
            </div>
        `;
        resultsCount.textContent = '0 resultados';
        return;
    }
    
    resultsCount.textContent = `${results.length} pieza(s) encontrada(s)`;
    
    results.forEach((grupo, index) => {
        // Validar y obtener valores con defaults
        const partNumber = grupo.part_number || 'unknown';
        const description = grupo.description || 'Sin descripción';
        const make = grupo.make || 'Marca desconocida';
        const partGroup = grupo.part_group || 'N/A';
        const category = grupo.category || 'N/A';
        const position = grupo.position || 'N/A';
        
        // Crear ID seguro para el contenedor
        const safeId = `modelos-${partNumber.toString().replace(/\s+/g, '-')}-${index}`;
        
        const partElement = document.createElement('div');
        partElement.className = 'bg-white p-6 rounded-lg border border-gray-200 hover:shadow-md transition mb-6';
        
        // Crear header
        const headerDiv = document.createElement('div');
        headerDiv.className = 'flex justify-between items-start mb-4';
        
        const contentDiv = document.createElement('div');
        contentDiv.className = 'flex-1';
        
        const title = document.createElement('h4');
        title.className = 'font-medium text-xl text-gray-800 mb-2';
        title.textContent = description;
        
        const detailsDiv = document.createElement('div');
        detailsDiv.className = 'flex flex-wrap gap-4 text-sm text-gray-600 mb-3';
        
        // Número de parte
        const partNumberSpan = document.createElement('span');
        partNumberSpan.className = 'font-mono bg-gray-100 px-2 py-1 rounded';
        partNumberSpan.textContent = `#${partNumber}`;
        
        // Grupo
        const groupSpan = document.createElement('span');
        groupSpan.textContent = `Grupo: ${partGroup}`;
        
        // Categoría
        const categorySpan = document.createElement('span');
        categorySpan.textContent = `Categoría: ${category}`;
        
        // Posición
        const positionSpan = document.createElement('span');
        positionSpan.textContent = `Posición: ${position}`;
        
        // Agregar detalles
        detailsDiv.appendChild(partNumberSpan);
        detailsDiv.appendChild(groupSpan);
        detailsDiv.appendChild(categorySpan);
        detailsDiv.appendChild(positionSpan);
        
        // Cantidad
        const quantitySpan = document.createElement('span');
        quantitySpan.className = 'bg-blue-100 text-blue-600 text-sm font-medium px-3 py-1 rounded ml-4 whitespace-nowrap';
        
        let cantidadTexto = 'Disponibilidad variada';
        if (grupo.min_quantity !== null && grupo.min_quantity !== undefined && 
            grupo.max_quantity !== null && grupo.max_quantity !== undefined) {
            if (grupo.min_quantity === grupo.max_quantity) {
                cantidadTexto = `${grupo.min_quantity} disponibles`;
            } else {
                cantidadTexto = `${grupo.min_quantity}-${grupo.max_quantity} disponibles`;
            }
        }
        quantitySpan.textContent = cantidadTexto;
        
        // Construir header
        contentDiv.appendChild(title);
        contentDiv.appendChild(detailsDiv);
        headerDiv.appendChild(contentDiv);
        headerDiv.appendChild(quantitySpan);
        
        // Sección de modelos
        const modelsSection = document.createElement('div');
        modelsSection.className = 'border-t border-gray-200 pt-4';
        
        const modelsTitle = document.createElement('h5');
        modelsTitle.className = 'font-semibold text-gray-700 mb-3 flex items-center';
        
        const carIcon = document.createElement('i');
        carIcon.className = 'fas fa-car mr-2';
        modelsTitle.appendChild(carIcon);
        
        const titleText = document.createTextNode(`${make} - Modelos Compatibles`);
        modelsTitle.appendChild(titleText);
        
        const modelsContainer = document.createElement('div');
        modelsContainer.className = 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4';
        modelsContainer.id = safeId;
        
        // Agregar modelos si existen
        if (grupo.models && typeof grupo.models === 'object') {
            Object.entries(grupo.models).forEach(([model, data]) => {
                if (!model || !data) return;
                
                const modelCard = document.createElement('div');
                modelCard.className = 'bg-gray-50 p-3 rounded border border-gray-200';
                
                const modelHeader = document.createElement('div');
                modelHeader.className = 'flex justify-between items-start mb-2';
                
                const modelName = document.createElement('h6');
                modelName.className = 'font-medium text-gray-800';
                modelName.textContent = model;
                
                modelHeader.appendChild(modelName);
                
                // Cantidad del modelo
                if (data.min_quantity !== null && data.min_quantity !== undefined && 
                    data.max_quantity !== null && data.max_quantity !== undefined) {
                    const modelQty = document.createElement('span');
                    modelQty.className = data.min_quantity === data.max_quantity 
                        ? 'bg-green-100 text-green-600 text-xs px-2 py-1 rounded ml-2'
                        : 'bg-orange-100 text-orange-600 text-xs px-2 py-1 rounded ml-2';
                    modelQty.textContent = data.min_quantity === data.max_quantity 
                        ? `${data.min_quantity} disp.`
                        : `${data.min_quantity}-${data.max_quantity} disp.`;
                    modelHeader.appendChild(modelQty);
                }
                
                // Años
                const yearsPara = document.createElement('p');
                yearsPara.className = 'text-sm text-blue-600';
                
                const calendarIcon = document.createElement('i');
                calendarIcon.className = 'fas fa-calendar-alt mr-1';
                yearsPara.appendChild(calendarIcon);
                
                const yearsText = document.createTextNode(data.years?.texto || 'N/A');
                yearsPara.appendChild(yearsText);
                
                // Botón de detalles
                const detailsBtn = document.createElement('div');
                detailsBtn.className = 'mt-2 text-right';
                
                const btn = document.createElement('button');
                btn.className = 'text-blue-600 hover:text-blue-800 text-xs font-medium';
                btn.textContent = 'Ver detalles';
                btn.onclick = () => {
                    if (make && model && partNumber) {
                        verDetallesModelo(make, model, partNumber);
                    }
                };
                
                detailsBtn.appendChild(btn);
                
                // Construir tarjeta de modelo
                modelCard.appendChild(modelHeader);
                modelCard.appendChild(yearsPara);
                modelCard.appendChild(detailsBtn);
                
                modelsContainer.appendChild(modelCard);
            });
        } else {
            // Mensaje si no hay modelos
            const noModelsMsg = document.createElement('p');
            noModelsMsg.className = 'text-gray-500 text-sm';
            noModelsMsg.textContent = 'No se encontraron modelos específicos';
            modelsContainer.appendChild(noModelsMsg);
        }
        
        // Construir sección de modelos
        modelsSection.appendChild(modelsTitle);
        modelsSection.appendChild(modelsContainer);
        
        // Construir elemento principal
        partElement.appendChild(headerDiv);
        partElement.appendChild(modelsSection);
        
        container.appendChild(partElement);
    });
    
    document.getElementById('general-results').classList.remove('hidden');
}

// Función para ver detalles de un modelo específ

async function verDetalles(make, model, partNumber) {
    try {
        
        mostrarLoader();
        
        const response = await fetch('{{ route("api.obtener.detalles") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                make: make,
                model: model,
                part_number: partNumber
            })
        });
        
        const detalles = await response.json();
        mostrarModalDetalles(make, model, partNumber, detalles);
        
    } catch (error) {
        console.error('Error al obtener detalles:', error);
        mostrarError('No se pudieron cargar los detalles. Intenta nuevamente.');
    } finally {
        ocultarLoader();
    }
}

function mostrarModalDetalles(make, model, partNumber, detalles) {
    let modal = document.getElementById('detalles-modal');
    
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'detalles-modal';
        modal.className = 'fixed inset-0 bg-gray-800 bg-opacity-75 flex items-center justify-center z-50 hidden';
        modal.innerHTML = `
            <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full mx-4 max-h-96 overflow-hidden flex flex-col">
                <div class="flex justify-between items-center px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800" id="modal-title"></h3>
                    <button onclick="cerrarModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="px-6 py-4 flex-1 overflow-y-auto">
                    <div class="mb-4">
                        <p class="text-sm text-gray-600" id="modal-part-number"></p>
                    </div>
                    <div id="modal-content"></div>
                </div>
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    <button onclick="cerrarModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        Cerrar
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
    }

    document.getElementById('modal-title').textContent = `${make} ${model}`;
    document.getElementById('modal-part-number').textContent = `Número de parte: ${partNumber}`;

    const modalContent = document.getElementById('modal-content');
    modalContent.innerHTML = `
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Año</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cantidad</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Posición</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    ${detalles.map((detalle, index) => `
                        <tr class="${index % 2 === 0 ? 'bg-white' : 'bg-gray-50'} hover:bg-gray-100">
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">${detalle.year}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    ${detalle.quantity}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">${detalle.position || 'N/A'}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">${detalle.notes || 'Sin notas'}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        </div>
        
        ${detalles.length === 0 ? `
            <div class="text-center py-8">
                <i class="fas fa-info-circle text-3xl text-gray-300 mb-3"></i>
                <p class="text-gray-500">No se encontraron detalles específicos</p>
            </div>
        ` : ''}
    `;
    
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden'; 
}

function cerrarModal() {
    const modal = document.getElementById('detalles-modal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = ''; 
    }
}


function mostrarLoader() {
    let loader = document.getElementById('detalles-loader');
    
    if (!loader) {
        loader = document.createElement('div');
        loader.id = 'detalles-loader';
        loader.className = 'fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50';
        loader.innerHTML = `
            <div class="bg-white rounded-lg p-6 flex items-center">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mr-3"></div>
                <span class="text-gray-700">Cargando detalles...</span>
            </div>
        `;
        document.body.appendChild(loader);
    } else {
        loader.classList.remove('hidden');
    }
}

function ocultarLoader() {
    const loader = document.getElementById('detalles-loader');
    if (loader) {
        loader.classList.add('hidden');
    }
}


function mostrarError(mensaje) {
    let notificacion = document.getElementById('error-notification');
    
    if (!notificacion) {
        notificacion = document.createElement('div');
        notificacion.id = 'error-notification';
        notificacion.className = 'fixed top-4 right-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded shadow-lg z-50';
        document.body.appendChild(notificacion);
    }
    
    notificacion.innerHTML = `
        <div class="flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <span>${mensaje}</span>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-red-700 hover:text-red-900">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;

    setTimeout(() => {
        if (notificacion.parentElement) {
            notificacion.remove();
        }
    }, 5000);
}

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        cerrarModal();
    }
});

// Cerrar modal haciendo click fuera del contenido
document.addEventListener('click', function(event) {
    const modal = document.getElementById('detalles-modal');
    if (modal && !modal.classList.contains('hidden') && event.target === modal) {
        cerrarModal();
    }
});
// **************************************************************************************************
// **************************************************************************************************

// Cargar modelos basados en la marca seleccionada
async function cargarModelos() {
    const marca = document.getElementById('make-filter').value;
    const modeloSelect = document.getElementById('model-filter');
    const yearSelect = document.getElementById('year-filter');
    
    if (!marca) {
        modeloSelect.disabled = true;
        yearSelect.disabled = true;
        modeloSelect.innerHTML = '<option value="">Seleccionar modelo</option>';
        yearSelect.innerHTML = '<option value="">Seleccionar año</option>';
        return;
    }
    
    try {
        const response = await fetch(`{{ route("api.modelos.por.marca") }}?make=${encodeURIComponent(marca)}`);
        const modelos = await response.json();
        
        modeloSelect.innerHTML = '<option value="">Seleccionar modelo</option>';
        modelos.forEach(modelo => {
            modeloSelect.innerHTML += `<option value="${modelo}">${modelo}</option>`;
        });
        
        modeloSelect.disabled = false;
        yearSelect.disabled = true;
        yearSelect.innerHTML = '<option value="">Seleccionar año</option>';
    } catch (error) {
        console.error('Error cargando modelos:', error);
    }
}

async function cargarAnos() {
    const marca = document.getElementById('make-filter').value;
    const modelo = document.getElementById('model-filter').value;
    const yearSelect = document.getElementById('year-filter');
    
    if (!marca || !modelo) {
        yearSelect.disabled = true;
        yearSelect.innerHTML = '<option value="">Seleccionar año</option>';
        return;
    }
    
    try {
        const response = await fetch(
            `{{ route("api.anos.por.modelo") }}?make=${encodeURIComponent(marca)}&model=${encodeURIComponent(modelo)}`
        );
        const anos = await response.json();
        
        yearSelect.innerHTML = '<option value="">Seleccionar año</option>';
        anos.forEach(ano => {
            yearSelect.innerHTML += `<option value="${ano}">${ano}</option>`;
        });
        
        yearSelect.disabled = false;
    } catch (error) {
        console.error('Error cargando años:', error);
    }
}

async function performFilteredSearch() {
    const form = document.getElementById('filtered-search-form');
    const formData = new FormData(form);
    const filtros = Object.fromEntries(formData.entries());

    if (!filtros.make || !filtros.model || !filtros.year) {
        alert('Por favor, complete los filtros obligatorios: Marca, Modelo y Año');
        return;
    }
    
    try {
        const response = await fetch('{{ route("api.buscar.filtrado") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(filtros)
        });
        
        const data = await response.json();
        displayFilteredResults(data);
    } catch (error) {
        console.error('Error en la búsqueda filtrada:', error);
    }
}

function displayFilteredResults(results) {
    const container = document.getElementById('filtered-results-container');
    const resultsCount = document.getElementById('filtered-results-count');
    
    container.innerHTML = '';
    
    if (results.length === 0) {
        container.innerHTML = `
            <div class="text-center py-8">
                <i class="fas fa-search fa-3x text-gray-300 mb-4"></i>
                <p class="text-gray-500">No se encontraron piezas para los filtros seleccionados</p>
            </div>
        `;
        resultsCount.textContent = '0 resultados';
    } else {
        resultsCount.textContent = `${results.length} resultado(s)`;
        
        results.forEach(pieza => {
            console.log(pieza);
            const partElement = document.createElement('div');
            partElement.className = 'bg-gray-50 p-4 rounded-lg border border-gray-200 hover:shadow-md transition';
            partElement.innerHTML = `
                <div class="flex justify-between items-start mb-3">
                    <div class="flex-1">
                        <h4 class="font-medium text-lg text-gray-800 mb-1">${pieza.description}</h4>
                        <p class="text-gray-600 text-sm mb-2">Número: <span class="font-mono">${pieza.part_number}</span> | Grupo: ${pieza.PartGroup || 'N/A'}</p>
                        <p class="text-gray-600 text-sm">Categoría: ${pieza.Category || 'N/A'} | Posición: ${pieza.Position || 'N/A'}</p>
                    </div>
                    <span class="bg-blue-100 text-blue-600 text-xs font-medium px-2 py-1 rounded ml-4">${pieza.quantity} disponibles</span>
                </div>
                <div class="pt-3 border-t border-gray-200 flex justify-between items-center">
                    <p class="text-sm text-gray-600">
                        <i class="fas fa-car mr-1"></i>Compatibilidad: ${pieza.Make} ${pieza.model} (${pieza.Year})
                    </p>
                    
                </div>
            `;
            container.appendChild(partElement);
        });
    }
    
    document.getElementById('filtered-results').classList.remove('hidden');
}


</script>
<style>
    /* Animaciones para el modal */
@keyframes modalFadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}

#detalles-modal > div {
    animation: modalFadeIn 0.3s ease-out;
}

/* Scroll personalizado para la tabla */
#modal-content::-webkit-scrollbar {
    width: 6px;
}

#modal-content::-webkit-scrollbar-track {
    background: #f1f1f1;
}

#modal-content::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

#modal-content::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Mejorar la visualización de modelos */
.modelo-card {
    transition: all 0.2s ease;
}

.modelo-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}
</style>
<style>
/* Estilos para los grupos */
#partgroup-filter {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 0.5rem center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
}

.partgroup-option {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
</style>
@endsection