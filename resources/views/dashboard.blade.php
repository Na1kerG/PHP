<x-app-layout>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-emerald-600 text-white rounded-2xl p-6 flex items-center justify-between shadow-lg">
                    <div>
                        <h3 class="text-lg font-semibold">Equipos en Stock</h3>
                        <p class="text-3xl font-bold">logica proximamente</p>
                    </div>
                    <i class="fa-solid fa-boxes-stacked text-4xl opacity-80"></i>
                </div>

                <div class="bg-blue-600 text-white rounded-2xl p-6 flex items-center justify-between shadow-lg">
                    <div>
                        <h3 class="text-lg font-semibold">Equipos en Tránsito</h3>
                        <p class="text-3xl font-bold">logica proximamente</p>
                    </div>
                    <i class="fa-solid fa-truck-fast text-4xl opacity-80"></i>
                </div>

                <div class="bg-amber-500 text-white rounded-2xl p-6 flex items-center justify-between shadow-lg">
                    <div>
                        <h3 class="text-lg font-semibold">Entradas hoy</h3>
                        <p class="text-3xl font-bold">logica proximamente</p>
                    </div>
                    <i class="fa-solid fa-arrow-down text-4xl opacity-80"></i>
                </div>

                <div class="bg-rose-600 text-white rounded-2xl p-6 flex items-center justify-between shadow-lg">
                    <div>
                        <h3 class="text-lg font-semibold">Salidas hoy</h3>
                        <p class="text-3xl font-bold">logica proximamente</p>
                    </div>
                    <i class="fa-solid fa-arrow-up text-4xl opacity-80"></i>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <div class="lg:col-span-2 bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Stock Actual</h3>
                    <p class="text-gray-500">Próximamente: Tabla de stock...</p>
                </div>

                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Actividad Reciente</h3>
                    <p class="text-gray-500">Próximamente: Lista de movimientos...</p>
                </div>

            </div>
        </div>
    </div>

</x-app-layout>