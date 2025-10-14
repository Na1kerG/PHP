<div>
    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Gestión de Inventario y Catálogos</h2>

            <div x-data="{ tab: 'stock' }">
                <div class="border-b border-gray-200 mb-6">
                    <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                        <button @click="tab = 'stock'"
                                :class="{'border-indigo-500 text-indigo-600': tab === 'stock', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'stock'}"
                                class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            Stock Actual
                        </button>
                        <button @click="tab = 'marcas'"
                                :class="{'border-indigo-500 text-indigo-600': tab === 'marcas', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'marcas'}"
                                class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            Marcas
                        </button>
                        <button @click="tab = 'categorias'"
                                :class="{'border-indigo-500 text-indigo-600': tab === 'categorias', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'categorias'}"
                                class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            Categorías
                        </button>
                        <button @click="tab = 'ubicaciones'"
                                :class="{'border-indigo-500 text-indigo-600': tab === 'ubicaciones', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'ubicaciones'}"
                                class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            Ubicaciones
                        </button>
                    </nav>
                </div>

                <div>
                    <div x-show="tab === 'stock'">
                        <div class="bg-white p-6 rounded-lg shadow">
                           <h3 class="text-lg font-semibold">Inventario de Equipos</h3>
                           <p class="text-gray-500 mt-2">Próximamente: Tabla con todos los equipos en el depósito.</p>
                        </div>
                    </div>
                    <div x-show="tab === 'marcas'">
                         <div class="bg-white p-6 rounded-lg shadow">
                           <h3 class="text-lg font-semibold">Administrar Marcas</h3>
                           <p class="text-gray-500 mt-2">Próximamente: Formulario para añadir y tabla para listar las marcas.</p>
                        </div>
                    </div>
                    <div x-show="tab === 'categorias'">
                         <div class="bg-white p-6 rounded-lg shadow">
                           <h3 class="text-lg font-semibold">Administrar Categorías</h3>
                           <p class="text-gray-500 mt-2">Próximamente: Formulario para añadir y tabla para listar las categorías.</p>
                        </div>
                    </div>
                    <div x-show="tab === 'ubicaciones'">
                         <div class="bg-white p-6 rounded-lg shadow">
                           <h3 class="text-lg font-semibold">Administrar Ubicaciones</h3>
                           <p class="text-gray-500 mt-2">Próximamente: Formulario para añadir y tabla para listar las estanterías.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>