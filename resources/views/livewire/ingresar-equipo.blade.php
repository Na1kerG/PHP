<div>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <h2 class="text-2xl font-bold mb-6 text-[rgb(47,98,197)]">Ingresar Nuevo Equipo</h2>
                
                @if (session()->has('message'))
                    <div class="bg-emerald-500 text-white p-4 rounded-lg mb-6">
                        {{ session('message') }}
                    </div>
                @endif

                <form wire:submit.prevent="save">
                    <div class="mb-6 pb-6 border-b">
                        <label for="search_cliente" class="block font-medium text-sm text-gray-700">Buscar o Registrar Cliente por CI o RUT</label>
                        <input id="search_cliente" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Ingrese CI o RUT..." autocomplete="off">
                        </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div>
                            <div>
                                <label for="nombre" class="block font-medium text-sm text-gray-700">Nombre del Equipo</label>
                                <input id="nombre" type="text" wire:model="nombre" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Ej: Laptop para Oficina">
                                @error('nombre') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="mt-4">
                                <label for="categoria" class="block font-medium text-sm text-gray-700">Categoría</label>
                                <select id="categoria" wire:model="categoria_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="">Seleccione una categoría...</option>
                                    @foreach($categorias as $categoria)
                                        <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                                    @endforeach
                                </select>
                                @error('categoria_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>

                             <div class="mt-4">
                                <label for="marca" class="block font-medium text-sm text-gray-700">Marca</label>
                                <select id="marca" wire:model="marca_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="">Seleccione una marca...</option>
                                     @foreach($marcas as $marca)
                                        <option value="{{ $marca->id }}">{{ $marca->nombre }}</option>
                                    @endforeach
                                </select>
                                @error('marca_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>

                             <div class="mt-4">
                                <label for="modelo" class="block font-medium text-sm text-gray-700">Modelo (Opcional)</label>
                                <input id="modelo" type="text" wire:model="modelo" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Ej: Latitude 5420">
                                @error('modelo') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <div>
                                <label for="numero_serie" class="block font-medium text-sm text-gray-700">Número de Serie</label>
                                <input id="numero_serie" type="text" wire:model="numero_serie" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="N/S: GX-123-456">
                                @error('numero_serie') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="mt-4">
                                <label for="condicion" class="block font-medium text-sm text-gray-700">Condición</label>
                                <select id="condicion" wire:model="condicion" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="">Seleccione una condición...</option>
                                    <option value="Nuevo">Nuevo</option>
                                    <option value="Usado - Buen estado">Usado - Buen estado</option>
                                    <option value="Usado - Con detalles">Usado - Con detalles</option>
                                    <option value="Dañado">Dañado</option>
                                </select>
                                @error('condicion') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="mt-4">
                                <label for="origen" class="block font-medium text-sm text-gray-700">Origen del Equipo</label>
                                <input id="origen" type="text" wire:model="origen" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Ej: Oficina Central del Cliente">
                                @error('origen') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="mt-4">
                                <label for="entregado_por" class="block font-medium text-sm text-gray-700">Nombre de quien entrega (Opcional)</label>
                                <input id="entregado_por" type="text" wire:model="entregado_por" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Ej: Juan Pérez (Técnico)">
                                @error('entregado_por') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t pt-6 mt-6">
                        <div>
                            <label for="estanteria_id" class="block font-medium text-sm text-gray-700">Ubicación Asignada</label>
                            <select id="estanteria_id" wire:model="estanteria_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">Seleccione una ubicación...</option>
                                @foreach($estanterias as $estanteria)
                                    <option value="{{ $estanteria->id }}">Estantería {{ $estanteria->numero_estanteria }}{{ $estanteria->lado_estanteria }} - Nivel {{ $estanteria->nivel }}</option>
                                @endforeach
                            </select>
                            @error('estanteria_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="estado" class="block font-medium text-sm text-gray-700">Estado / Propósito</label>
                             <select id="estado" wire:model="estado" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">Seleccione un estado...</option>
                                <option value="Almacenado">Almacenado</option>
                                <option value="En tránsito">En tránsito</option>
                                <option value="En revisión">En revisión</option>
                            </select>
                            @error('estado') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                     <div class="mt-4">
                        <label for="descripcion" class="block font-medium text-sm text-gray-700">Descripción / Notas Adicionales (Opcional)</label>
                        <textarea id="descripcion" wire:model="descripcion" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
                        @error('descripcion') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end mt-6">
                        <button type="submit" class="px-4 py-2 bg-[rgb(47,98,197)]  text-white rounded-md hover:bg-[rgb(7,19,38)] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                            Guardar Equipo
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>