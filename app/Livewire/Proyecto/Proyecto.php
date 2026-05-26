<?php

namespace App\Livewire\Proyecto;

use App\Models\Proyecto as ModelsProyecto;
use Livewire\Component;
use Livewire\WithPagination;

class Proyecto extends Component
{

    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    /* =========================
     | FORM
     ========================= */
    public $nombre;
    public $estado = 'activo';

    /* =========================
     | EDICIÓN
     ========================= */
    public $proyectoId;
    public $editando = false;

    /* =========================
     | FILTROS
     ========================= */
    public $buscar = '';
    public $filtroEstado = '';

    /* =========================
     | VALIDACIÓN
     ========================= */
    protected function rules()
    {
        return [
            'nombre' => 'required|string|max:255',
            'estado' => 'required|in:activo,finalizado',
        ];
    }

    /* =========================
     | PAGINACIÓN
     ========================= */
    public function updatingBuscar()
    {
        $this->resetPage();
    }

    public function updatingFiltroEstado()
    {
        $this->resetPage();
    }

    /* =========================
     | GUARDAR
     ========================= */
    public function guardar()
    {
        $this->validate();

        ModelsProyecto::create([
            'nombre' => strtoupper($this->nombre),
            'estado' => $this->estado,
        ]);

        $this->resetFormulario();

        $this->dispatch(
            'alert',
            [
                'type' => 'success',
                'title' => 'Proyecto registrado',
                'message' => 'El proyecto se guardó correctamente'
            ]
        );
    }

    /* =========================
     | EDITAR
     ========================= */
    public function editar($id)
    {
        $proyecto = ModelsProyecto::findOrFail($id);

        $this->proyectoId = $proyecto->id;
        $this->nombre = $proyecto->nombre;
        $this->estado = $proyecto->estado;

        $this->editando = true;
    }

    /* =========================
     | ACTUALIZAR
     ========================= */
    public function actualizar()
    {
        $this->validate();

        $proyecto = ModelsProyecto::findOrFail($this->proyectoId);

        $proyecto->update([
            'nombre' => strtoupper($this->nombre),
            'estado' => $this->estado,
        ]);

        $this->resetFormulario();

        $this->dispatch(
            'alert',
            [
                'type' => 'success',
                'title' => 'Proyecto actualizado',
                'message' => 'Los cambios se guardaron correctamente'
            ]
        );
    }

    /* =========================
     | CAMBIAR ESTADO
     ========================= */
    public function cambiarEstado($id)
    {
        $proyecto = ModelsProyecto::findOrFail($id);

        $proyecto->update([
            'estado' => $proyecto->estado === 'activo'
                ? 'finalizado'
                : 'activo'
        ]);
    }

    /* =========================
     | ELIMINAR
     ========================= */
    public function eliminar($id)
    {
        ModelsProyecto::findOrFail($id)->delete();

        $this->dispatch(
            'alert',
            [
                'type' => 'success',
                'title' => 'Proyecto eliminado',
                'message' => 'El proyecto se eliminó correctamente'
            ]
        );
    }

    /* =========================
     | RESET
     ========================= */
    public function resetFormulario()
    {
        $this->reset([
            'proyectoId',
            'nombre',
            'estado',
            'editando',
        ]);

        $this->estado = 'activo';
    }

    public function render()
    {
        return view('livewire.proyecto.proyecto', [

            'proyectos' => ModelsProyecto::query()

                ->when(
                    $this->buscar,
                    fn($q) =>
                    $q->where('nombre', 'like', "%{$this->buscar}%")
                )

                ->when(
                    $this->filtroEstado,
                    fn($q) =>
                    $q->where('estado', $this->filtroEstado)
                )

                ->latest()
                ->paginate(10),
        ]);
    }
}
