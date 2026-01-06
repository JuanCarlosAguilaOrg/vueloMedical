<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Paciente;

class PacientesTable extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';

    public function updatedSearch()
    {
        $this->resetPage();
    }

   public function render()
{
    $query = Paciente::query();

    if ($this->search !== '') {
        $query->where(function ($q) {
            $q->where('nombre', 'like', "%{$this->search}%")
              ->orWhere('apellido', 'like', "%{$this->search}%")
              ->orWhere('correo_electronico', 'like', "%{$this->search}%");
        });
    }

    return view('livewire.pacientes-table', [
        'pacientes' => $query->paginate(10),
    ]);
}
}