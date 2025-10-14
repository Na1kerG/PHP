<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Equipo;
use Livewire\WithPagination;

class StockActual extends Component
{
    use WithPagination;

    // Propiedad para vincular al campo de búsqueda
    public $search = '';

    // Esta función se ejecuta automáticamente cuando la propiedad $search cambia
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        // La consulta ahora es más compleja para incluir el filtro
        $equipos = Equipo::with(['marca', 'categoria', 'cliente', 'estanteria'])
            ->where(function($query) {
                $query->where('numero_serie', 'like', '%' . $this->search . '%')
                      ->orWhere('nombre', 'like', '%' . $this->search . '%')
                      ->orWhereHas('marca', function($q) {
                          $q->where('nombre', 'like', '%' . $this->search . '%');
                      })
                      ->orWhereHas('categoria', function($q) {
                          $q->where('nombre', 'like', '%' . $this->search . '%');
                      });
            })
            ->paginate(10);

        return view('livewire.stock-actual', [
            'equipos' => $equipos,
        ]);
    }
}