<header class="bg-white shadow">
    <div class="max-w-7xl mx-auto py-2 sm:py-3 lg:py-4 px-4 sm:px-6 lg:px-8 flex justify-between items-center">

        
        <div>
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                Bienvenido, {{ Auth::user()->name }}! 👋
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ \Carbon\Carbon::now()->translatedFormat('l, d \de F \de Y') }}
            </p>
        </div>

        <div class="flex items-center space-x-4">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                    <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
                </span>
                <input type="text" placeholder="Buscar equipo..." class="pl-10 pr-4 py-2 border rounded-full w-64 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            @livewire('navigation-menu')
        </div>
        
    </div>
</header>