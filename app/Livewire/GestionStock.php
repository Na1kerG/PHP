<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;

class GestionStock extends Component
{
    // 2. Añade el atributo para especificar la plantilla correcta
    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.gestion-stock');
    }
}
