<div class="w-64 h-screen bg-azul-oscuro-logiui text-gray-200 sticky top-0 flex flex-col justify-between p-4">

    <div>
        <div class="flex justify-center py-4 mb-36">
            <a href="{{ route('dashboard') }}">
                <img src="{{ asset('images/logologiui.png') }}" alt="LogiUI Logo" class="h-14">
            </a>
        </div>

        <nav class="flex flex-col space-y-3">
            <a href="{{ route('dashboard') }}" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700">
                <i class="fa-solid fa-house w-6 text-center"></i>
                <span class="ml-3">Inicio</span>
            </a>
            <a href="{{ route('stock') }}" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700">
                <i class="fa-solid fa-boxes-stacked w-6 text-center"></i>
                <span class="ml-3">Stock</span>
            </a>
            <a href="{{ route('equipos.nuevo') }}" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700">
                <i class="fa-solid fa-plus w-6 text-center"></i>
                <span class="ml-3">Ingresar equipo</span>
            </a>
            <a href="#" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700">
                <i class="fa-solid fa-arrow-right-from-bracket w-6 text-center transform -rotate-180"></i>
                <span class="ml-3">Retirar equipo</span>
            </a>
            <a href="#" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700">
                <i class="fa-solid fa-location-dot w-6 text-center"></i>
                <span class="ml-3">Ubicaciones</span>
            </a>
            <a href="#" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700">
                <i class="fa-solid fa-chart-line w-6 text-center"></i>
                <span class="ml-3">Movimientos</span>
            </a>

        </nav>
    </div>

    <div>
       <a href="#" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700">
                <i class="fa-solid fa-gear w-6 text-center"></i>
                <span class="ml-3">Configuración</span>
        </a>
    </div>
</div>