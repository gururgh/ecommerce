@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center space-x-2 mr-4">
        <button
            id="sun"
            type="button"
            x-data=""
            @click="$store.darkMode.inactive()"
            class="p-2 rounded-full bg-white/20 hover:bg-white/30 backdrop-blur-sm border border-white/30 hover:border-white/50 transition-all duration-300 shadow-md hover:shadow-lg group"
            title="Modo claro">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-300 group-hover:text-yellow-200 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
        </button>

        <button
            id="moon"
            type="button"
            x-data=""
            @click="$store.darkMode.active()"
            class="p-2 rounded-full bg-white/20 hover:bg-white/30 backdrop-blur-sm border border-white/30 hover:border-white/50 transition-all duration-300 shadow-md hover:shadow-lg group"
            title="Modo oscuro">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-200 group-hover:text-blue-100 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
        </button>
    </div>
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
                <input type="text" id="general-search-input" placeholder="Ej: 000M46TS, Bujías, Chevrolet..."
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg">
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
                    <select id="make-filter" name="marca" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" onchange="cargarModelos()">
                        <option value="">Seleccionar marca</option>
                        @foreach($marcas as $marca)
                        <option value="{{ $marca }}">{{ $marca }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Modelo</label>
                    <select id="model-filter" name="modelo" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" disabled onchange="cargarAnos()">
                        <option value="">Seleccionar modelo</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Año</label>
                    <select id="year-filter" name="año" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" disabled>
                        <option value="">Seleccionar año</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Categoría (opcional)</label>
                    <select id="category-filter" name="categoria" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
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

        <div id="partgroup-search" class="tab-content p-6 hidden">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Buscar por Grupo de Piezas</h2>
            <p class="text-gray-600">Selecciona un grupo de partes para encontrar piezas específicas</p>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Marca</label>
                <select id="make-filter2" name="marca" class="w-1/2 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Seleccionar marca</option>
                    @foreach($marcas as $marca)
                    <option value="{{ $marca }}">{{ $marca }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Grupo de Partes</label>
                <select id="partgroup-filter" class="w-1/2 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Seleccionar grupo</option>
                    <!-- Los grupos se cargarán dinámicamente -->
                </select>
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
        const partGroups = [{
                code: 'Bujías',
                name: 'Bujías',
                icon: 'fas fa-fire'
            },
            {
                code: 'Filtros de aceite',
                name: 'Filtros de aceite',
                icon: 'fas fa-filter'
            },
            {
                code: 'Kits de afinación',
                name: 'Kits de afinación',
                icon: 'fas fa-tools'
            },
            {
                code: 'Kits de lubricación',
                name: 'Kits de lubricación',
                icon: 'fas fa-oil-can'
            },
            {
                code: 'Bombas de agua',
                name: 'Bombas de agua',
                icon: 'fas fa-tint'
            },
            {
                code: 'Sensores de oxígeno',
                name: 'Sensores de oxígeno',
                icon: 'fas fa-microchip'
            },
            {
                code: 'Alternadores',
                name: 'Alternadores',
                icon: 'fas fa-bolt'
            },
            {
                code: 'Baterías',
                name: 'Baterías',
                icon: 'fas fa-battery-full'
            },
            {
                code: 'Balatas',
                name: 'Balatas',
                icon: 'fas fa-stop-circle'
            },
            {
                code: 'Discos freno',
                name: 'Discos de freno',
                icon: 'fas fa-circle'
            },
            {
                code: 'Amortiguadores',
                name: 'Amortiguadores',
                icon: 'fas fa-car-side'
            },
            {
                code: 'Bandas',
                name: 'Bandas',
                icon: 'fas fa-link'
            },
            {
                code: 'Kits de tiempo',
                name: 'Kits de tiempo',
                icon: 'fas fa-clock'
            }
        ];

        function cargarPartGroups() {
            console.log('Cargando grupos de partes...');
            const select = document.getElementById('partgroup-filter');

            // Ordenar por nombre para mejor usabilidad
            partGroups.sort((a, b) => a.name.localeCompare(b.name));

            partGroups.forEach(group => {
                const option = document.createElement('option');
                option.value = group.code;
                option.textContent = `${group.name}`;
                select.appendChild(option);
            });
        }

        // Llamar al cargar la página
        document.addEventListener('DOMContentLoaded', () => {
            cargarPartGroups();
            const input = document.getElementById('general-search-input');
            if (input) {
                input.addEventListener('input', debounceSearch);
                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        debounceSearch();
                    }
                });
            }
        });

        // Función para realizar búsqueda por PartGroup
        async function performPartGroupSearch() {
            const partGroup = document.getElementById('partgroup-filter').value;
            const makefilter = document.getElementById('make-filter2').value;
            console.log('Grupo seleccionado:', partGroup);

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
                    body: JSON.stringify({
                        part_group: partGroup,
                        marca: makefilter
                    })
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

        // Función para mostrar resultados de búsqueda por grupo
        function displayPartGroupResults(results, partGroupCode) {
            const container = document.getElementById('partgroup-results-container');
            const resultsCount = document.getElementById('partgroup-results-count');

            container.innerHTML = '';

            // Encontrar el nombre del grupo seleccionado
            const grupoSeleccionado = partGroups.find(g => g.code === partGroupCode);
            const nombreGrupo = grupoSeleccionado ? grupoSeleccionado.name : partGroupCode;

            if (!results || results.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-8">
                        <i class="fas fa-search fa-3x text-gray-300 mb-4"></i>
                        <p class="text-gray-500">No se encontraron piezas para el grupo ${nombreGrupo}</p>
                    </div>
                `;
                resultsCount.textContent = '0 resultados';
            } else {
                resultsCount.textContent = `${results.length} pieza(s) encontrada(s) en ${nombreGrupo}`;

                // Mostrar resultados
                results.forEach(pieza => {
                    const partElement = document.createElement('div');
                    partElement.className = 'bg-white p-4 rounded-lg border border-gray-200 hover:shadow-md transition';

                    // Formatear rango de años
                    let añosTexto = 'N/A';
                    if (pieza.año_inicial && pieza.año_final) {
                        if (pieza.año_inicial === pieza.año_final) {
                            añosTexto = pieza.año_inicial.toString();
                        } else {
                            añosTexto = `${pieza.año_inicial}-${pieza.año_final}`;
                        }
                    } else if (pieza.año_inicial) {
                        añosTexto = pieza.año_inicial.toString();
                    }

                    partElement.innerHTML = `
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex-1">
                                <h4 class="font-medium text-lg text-gray-800 mb-1">${pieza.descripcion || 'Sin descripción'}</h4>
                                <p class="text-gray-600 text-sm mb-2">
                                    Número: <span class="font-mono bg-gray-100 px-2 py-1 rounded">${pieza.numero_parte}</span> 
                                    | Grupo: ${pieza.grupo_parte || 'N/A'}
                                </p>
                                <p class="text-gray-600 text-sm">
                                    Categoría: ${pieza.categoria || 'N/A'} 
                                    | Posición: ${pieza.posicion || 'N/A'}
                                </p>
                            </div>
                        </div>
                        
                        <div class="pt-3 border-t border-gray-200">
                            <p class="text-sm text-gray-600 mb-2">
                                <i class="fas fa-car mr-1"></i>
                                <span class="font-medium">${pieza.marca || 'N/A'} ${pieza.modelo || 'N/A'}</span>
                            </p>
                            <p class="text-sm text-blue-600 font-medium">
                                <i class="fas fa-calendar-alt mr-1"></i>
                                Años: ${añosTexto}
                            </p>
                            ${pieza.tipo_motor ? `<p class="text-sm text-gray-600 mt-1">
                                <i class="fas fa-cog mr-1"></i>
                                Motor: ${pieza.tipo_motor} ${pieza.desplazamiento || ''}
                            </p>` : ''}
                        </div>
                    `;

                    container.appendChild(partElement);
                });
            }

            document.getElementById('partgroup-results').classList.remove('hidden');
        }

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

            // Ocultar otros resultados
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
                mostrarLoader();
                const response = await fetch('{{ route("api.buscar.general") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        termino: searchTerm
                    })
                });

                const data = await response.json();
                displayGeneralResults(data);
            } catch (error) {
                console.error('Error en la búsqueda:', error);
                mostrarError('Error al realizar la búsqueda');
            } finally {
                ocultarLoader();
            }
        }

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
                const partNumber = grupo.numero_parte || 'unknown';
                const description = grupo.descripcion || 'Sin descripción';
                const make = grupo.marca || 'Marca desconocida';
                const partGroup = grupo.grupo_parte || 'N/A';
                const category = grupo.categoria || 'N/A';
                const position = grupo.posicion || 'N/A';
                const tipoMotor = grupo.tipo_motor || '';
                const desplazamiento = grupo.desplazamiento || '';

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

                // Información del motor si existe
                if (tipoMotor || desplazamiento) {
                    const motorSpan = document.createElement('span');
                    motorSpan.textContent = `Motor: ${tipoMotor} ${desplazamiento}`.trim();
                    detailsDiv.appendChild(motorSpan);
                }

                // Construir header
                contentDiv.appendChild(title);
                contentDiv.appendChild(detailsDiv);
                headerDiv.appendChild(contentDiv);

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

        async function verDetallesModelo(marca, modelo, numero_parte) {
            try {
                mostrarLoader();

                const response = await fetch('{{ route("api.obtener.detalles") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        marca: marca,
                        modelo: modelo,
                        numero_parte: numero_parte
                    })
                });

                const detalles = await response.json();
                mostrarModalDetalles(marca, modelo, numero_parte, detalles);

            } catch (error) {
                console.error('Error al obtener detalles:', error);
                mostrarError('No se pudieron cargar los detalles. Intenta nuevamente.');
            } finally {
                ocultarLoader();
            }
        }

        function mostrarModalDetalles(marca, modelo, numero_parte, detalles) {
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

            document.getElementById('modal-title').textContent = `${marca} ${modelo}`;
            document.getElementById('modal-part-number').textContent = `Número de parte: ${numero_parte}`;

            const modalContent = document.getElementById('modal-content');

            if (detalles.length === 0) {
                modalContent.innerHTML = `
                    <div class="text-center py-8">
                        <i class="fas fa-info-circle text-3xl text-gray-300 mb-3"></i>
                        <p class="text-gray-500">No se encontraron detalles específicos</p>
                    </div>
                `;
            } else {
                modalContent.innerHTML = `
                    <div class="space-y-4">
                        ${detalles.map((detalle, index) => `
                            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <p class="font-medium text-gray-700">Años:</p>
                                        <p class="text-blue-600 font-mono">
                                            ${detalle.año_inicial}${detalle.año_final && detalle.año_final !== detalle.año_inicial ? `-${detalle.año_final}` : ''}
                                        </p>
                                    </div>
                                    ${detalle.tipo_motor ? `
                                        <div>
                                            <p class="font-medium text-gray-700">Motor:</p>
                                            <p class="text-gray-600">${detalle.tipo_motor} ${detalle.desplazamiento || ''}</p>
                                        </div>
                                    ` : ''}
                                    ${detalle.posicion ? `
                                        <div class="col-span-2">
                                            <p class="font-medium text-gray-700">Posición:</p>
                                            <p class="text-gray-600">${detalle.posicion}</p>
                                        </div>
                                    ` : ''}
                                </div>
                            </div>
                        `).join('')}
                    </div>
                `;
            }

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
                const response = await fetch(`{{ route("api.modelos.por.marca") }}?marca=${encodeURIComponent(marca)}`);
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
                    `{{ route("api.anos.por.modelo") }}?marca=${encodeURIComponent(marca)}&modelo=${encodeURIComponent(modelo)}`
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

            if (!filtros.marca || !filtros.modelo || !filtros.año) {
                alert('Por favor, complete los filtros obligatorios: Marca, Modelo y Año');
                return;
            }

            try {
                mostrarLoader();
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
                mostrarError('Error al realizar la búsqueda filtrada');
            } finally {
                ocultarLoader();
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

                    // Formatear rango de años
                    let añosTexto = 'N/A';
                    if (pieza.año_inicial && pieza.año_final) {
                        if (pieza.año_inicial === pieza.año_final) {
                            añosTexto = pieza.año_inicial.toString();
                        } else {
                            añosTexto = `${pieza.año_inicial}-${pieza.año_final}`;
                        }
                    } else if (pieza.año_inicial) {
                        añosTexto = pieza.año_inicial.toString();
                    }

                    partElement.innerHTML = `
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex-1">
                                <h4 class="font-medium text-lg text-gray-800 mb-1">${pieza.descripcion}</h4>
                                <p class="text-gray-600 text-sm mb-2">Número: <span class="font-mono">${pieza.numero_parte}</span> | Grupo: ${pieza.grupo_parte || 'N/A'}</p>
                                <p class="text-gray-600 text-sm">Categoría: ${pieza.categoria || 'N/A'} | Posición: ${pieza.posicion || 'N/A'}</p>
                            </div>
                        </div>
                        <div class="pt-3 border-t border-gray-200">
                            <p class="text-sm text-gray-600">
                                <i class="fas fa-car mr-1"></i>Compatibilidad: ${pieza.marca} ${pieza.modelo} (${añosTexto})
                            </p>
                            ${pieza.tipo_motor ? `
                                <p class="text-sm text-gray-600 mt-1">
                                    <i class="fas fa-cog mr-1"></i>Motor: ${pieza.tipo_motor} ${pieza.desplazamiento || ''}
                                </p>
                            ` : ''}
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
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        #detalles-modal>div {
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

    <script>
        // if(!('theme' in localStorage)) {
        //     localStorage.theme = 'dark'; // Establecer dark como predeterminado
        // }
        if (localStorage.theme === 'dark') {
            document.documentElement.classList.add('dark')
        } else {
            document.documentElement.classList.remove('dark')
        }

        const sun = document.querySelector('#sun');
        const moon = document.querySelector('#moon');

        document.addEventListener('alpine:init', () => {
            Alpine.store('darkMode', {
                init() {
                    window.matchMedia('(prefers-color-scheme: dark)').onchange = function() {
                        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                            document.documentElement.classList.add('dark')
                        } else {
                            document.documentElement.classList.remove('dark')
                        }
                    }
                    this.updateButtonsVisibility();
                },

                active() {
                    localStorage.theme = 'dark'
                    document.documentElement.classList.add('dark')
                    this.updateButtonsVisibility();
                },

                inactive() {
                    localStorage.theme = 'light'
                    document.documentElement.classList.remove('dark')
                    this.updateButtonsVisibility();
                },

                reset() {
                    localStorage.removeItem('theme')
                    if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                        document.documentElement.classList.add('dark')
                    } else {
                        document.documentElement.classList.remove('dark')
                    }
                    this.updateButtonsVisibility();
                },

                updateButtonsVisibility() {
                    const isDarkMode = document.documentElement.classList.contains('dark');
                    const sun = document.querySelector('#sun');
                    const moon = document.querySelector('#moon');

                    if (isDarkMode) {
                        sun.style.display = 'inline';
                        moon.style.display = 'none';
                    } else {
                        sun.style.display = 'none';
                        moon.style.display = 'inline';
                    }
                },
            })
        })
    </script>
    @endsection