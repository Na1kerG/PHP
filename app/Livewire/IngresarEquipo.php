<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Marca;
use App\Models\Categoria;
use App\Models\Estanteria;
use App\Models\Cliente;
use App\Models\Equipo;
use App\Models\Movimiento;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

class IngresarEquipo extends Component
{
    // Propiedades vinculadas al formulario
    public $categoria_id = '';
    public $marca_id = '';
    public $modelo = '';
    public $numero_serie = '';
    public $condicion = '';
    public $origen = '';
    public $nombre = ''; // Nombre general del equipo
    public $entregado_por = '';
    public $descripcion = '';
    public $estanteria_id = '';
    public $estado = '';
    public $cliente_id = ''; // Lo usaremos cuando implementemos el buscador de clientes

    // Datos para los menús desplegables
    public $marcas = [];
    public $categorias = [];
    public $estanterias = [];
    public $clientes = [];

    // Reglas de validación
    protected function rules()
    {
        return [
            'categoria_id' => 'required|exists:categorias,id',
            'marca_id' => 'required|exists:marcas,id',
            'numero_serie' => 'required|string|unique:equipos,numero_serie',
            'condicion' => 'required|string',
            'nombre' => 'required|string|max:255',
            'origen' => 'required|string',
            'estanteria_id' => 'required|exists:estanterias,id',
            'estado' => 'required|string',
            // --- Campos Opcionales ---
            'modelo' => 'nullable|string|max:255',
            'entregado_por' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
        ];
    }
    
    // Carga los datos iniciales
    public function mount()
    {
        $this->marcas = Marca::all();
        $this->categorias = Categoria::all();
        $this->estanterias = Estanteria::all();
        $this->clientes = Cliente::all(); // Preparado para el buscador
    }

    // Método que se ejecuta al presionar el botón "Guardar"
    public function save()
    {
        // 1. Validar los datos
        $validatedData = $this->validate();

        // 2. Añadir datos que no vienen del formulario
        $validatedData['user_id'] = Auth::id(); // ID del empleado logueado
        
        // Lógica temporal para el cliente_id hasta que hagamos el buscador
        // Por ahora, asignaremos el primer cliente que exista como ejemplo.
        $validatedData['cliente_id'] = Cliente::first()->id; 
        
        // Anexar quién entregó a la descripción
        if (!empty($this->entregado_por)) {
            $validatedData['descripcion'] = trim($this->descripcion . "\nEntregado por: " . $this->entregado_por);
        }
        
        // 3. Crear el equipo en la base de datos
        $equipo = Equipo::create($validatedData);

        // 4. Registrar el movimiento de entrada
        Movimiento::create([
            'tipo' => 'entrada',
            'equipo_id' => $equipo->id,
            'user_id' => Auth::id(),
        ]);

        // 5. Enviar mensaje de éxito y limpiar el formulario
        session()->flash('message', '¡Equipo ingresado correctamente!');
        $this->reset();
        $this->mount(); // Recargar los datos de los desplegables
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.ingresar-equipo');
    }
}