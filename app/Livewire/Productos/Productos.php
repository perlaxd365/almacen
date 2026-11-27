<?php

namespace App\Livewire\Productos;

use App\Models\Movimiento;
use App\Models\Producto;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Productos extends Component
{

    public $codigo, $nombre, $marca, $numero_serie, $color, $tipo = 'consumible',
        $unidad = 'unidad', $stock = 0, $estado = true;

    public function mount()
    {
        $this->codigo = $this->generarCodigo();
    }
    protected $rules = [
        'codigo' => 'required|unique:productos,codigo',
        'nombre' => 'required',
        'marca' => 'nullable|string|max:255',
        'numero_serie' => 'nullable|string|max:255',
        'color' => 'nullable|string|max:255',
        'tipo' => 'required',
        'unidad' => 'required',
        'stock' => 'integer|min:0'
    ];

    public function guardar()
    {
        $this->validate();

        DB::transaction(function () {
            $producto = Producto::create([
                'codigo' => $this->codigo,
                'nombre' => $this->nombre,
                'marca' => $this->marca,
                'numero_serie' => $this->numero_serie,
                'color' => $this->color,
                'tipo' => $this->tipo,
                'unidad' => $this->unidad,
                'stock' => $this->stock,
                'estado' => $this->estado,
            ]);

            // Si el producto nace con stock, registrar la entrada inicial en el kardex
            if ((int) $this->stock > 0) {
                Movimiento::create([
                    'producto_id' => $producto->id,
                    'user_id' => Auth::id(),
                    'tipo' => 'entrada',
                    'cantidad' => (int) $this->stock,
                    'es_prestamo_largo' => false,
                    'stock_anterior' => 0,
                    'stock_resultante' => (int) $this->stock,
                    'orden_compra_numero' => 'INICIAL',
                    'proyecto_nombre' => 'REGISTRO DE PRODUCTO',
                    'observacion' => 'Stock inicial al registrar producto',
                ]);
            }
        });

        $this->reset();
        $this->codigo = $this->generarCodigo();
        $this->dispatch(
            'alert',
            ['type' => 'success', 'title' => 'Se registro el producto correctamente', 'message' => 'Exito']
        );
    }



    public $producto_id;
    public function editar($id)
    {
        $producto = Producto::findOrFail($id);

        $this->producto_id   = $producto->id;
        $this->codigo = $producto->codigo;
        $this->nombre        = $producto->nombre;
        $this->marca         = $producto->marca;
        $this->numero_serie  = $producto->numero_serie;
        $this->color         = $producto->color;
        $this->tipo          = $producto->tipo;
        $this->unidad        = $producto->unidad;
        $this->stock         = $producto->stock;
        $this->estado        = $producto->estado;

        $this->dispatch('abrir-modal-editar');
    }


    public function actualizar()
    {
        $this->validate([
            'codigo' => 'required|unique:productos,codigo,' . $this->producto_id,
            'nombre' => 'required',
            'marca' => 'nullable|string|max:255',
            'numero_serie' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:255',
            'tipo'   => 'required',
        ]);

        Producto::where('id', $this->producto_id)->update([
            'codigo'        => $this->codigo,
            'nombre'        => $this->nombre,
            'marca'         => $this->marca,
            'numero_serie'  => $this->numero_serie,
            'color'         => $this->color,
            'tipo'          => $this->tipo,
            'unidad'        => $this->unidad,
            'stock'         => $this->stock,
            'estado'        => $this->estado,
        ]);

        $this->dispatch('cerrar-modal-editar');


        $this->resetForm();
        $this->dispatch(
            'alert',
            ['type' => 'success', 'title' => 'Producto actualizado correctamente', 'message' => 'Exito']
        );
    }

    protected $listeners = ['resetForm'];

    public function resetForm()
    {

        $this->codigo = $this->generarCodigo();
        $this->reset([
            'producto_id',
            'nombre',
            'marca',
            'numero_serie',
            'color',
            'tipo',
            'unidad',
            'stock',
            'estado',
        ]);
        $this->estado = true;
    }

    private function generarCodigo()
    {
        $ultimo = Producto::latest('id')->first();

        $numero = $ultimo ? intval(substr($ultimo->codigo, 4)) + 1 : 1;

        return 'SM-' . str_pad($numero, 5, '0', STR_PAD_LEFT);
    }

    public function updatingBuscar()
    {
        $this->resetPage();
    }

    public function confirmarEliminar($id)
    {
        $this->dispatch('confirmar-eliminacion', id: $id);
    }

    public function eliminarProducto($id)
    {
        Producto::findOrFail($id)->update([
            'estado' => false
        ]);

        $this->dispatch(
            'alert',
            ['type' => 'success', 'title' => 'Producto eliminado correctamente', 'message' => 'Exito']
        );
    }

    public function habilitarProducto($id)
    {
        Producto::findOrFail($id)->update([
            'estado' => true
        ]);

        $this->dispatch(
            'alert',
            ['type' => 'success', 'title' => 'Producto habilitado correctamente', 'message' => 'Exito']
        );
    }

    public  $buscar;

    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        return view('livewire.productos.productos', [
            'productos' => Producto::query()
                ->when($this->buscar, function ($q) {
                    $q->where(function ($q2) {
                        $q2->where('nombre', 'like', "%{$this->buscar}%")
                            ->orWhere('codigo', 'like', "%{$this->buscar}%")
                            ->orWhere('marca', 'like', "%{$this->buscar}%")
                            ->orWhere('numero_serie', 'like', "%{$this->buscar}%");
                    });
                })
                ->orderBy('nombre')
                ->paginate(20)
        ]);
    }
}
