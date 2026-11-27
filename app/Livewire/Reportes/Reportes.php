<?php

namespace App\Livewire\Reportes;

use App\Models\Movimiento;
use App\Models\Producto;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Component;
use Livewire\WithPagination;

class Reportes extends Component
{

    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    /* =========================
     | FILTROS
     ========================= */
    public $producto = '';
    public $tipo = '';
    public $desde;
    public $hasta;
    public $proyecto;
    public $trabajador;
    public $orden_compra;

    /* =========================
     | VISTA: detalle | totales
     ========================= */
    public $vista = 'detalle';

    /* =========================
     | RESET PAGINACI�N
     ========================= */
    public function updating()
    {
        $this->resetPage();
    }

    public function resetFiltros()
    {
        $this->reset(['producto', 'tipo', 'desde', 'hasta']);
    }

    /* =========================
     | QUERY BASE (REUTILIZABLE)
     ========================= */
    protected function aplicarFiltros($query)
    {
        return $query
            ->when($this->producto, function ($q) {
                $q->whereHas('producto', function ($p) {
                    $p->where('nombre', 'like', "%{$this->producto}%")
                        ->orWhere('codigo', 'like', "%{$this->producto}%")
                        ->orWhere('marca', 'like', "%{$this->producto}%")
                        ->orWhere('numero_serie', 'like', "%{$this->producto}%");
                });
            })
            ->when($this->trabajador, function ($q) {
                $q->whereHas('usuario', fn($p) =>
                    $p->where('name', 'like', "%{$this->trabajador}%")
                );
            })
            ->when($this->tipo, fn($q) =>
                $q->where('tipo', $this->tipo)
            )
            ->when($this->proyecto, fn($q) =>
                $q->where('proyecto_nombre', 'like', "%{$this->proyecto}%")
            )
            ->when($this->orden_compra, fn($q) =>
                $q->where('orden_compra_numero', 'like', "%{$this->orden_compra}%")
            )
            ->when($this->desde, fn($q) =>
                $q->whereDate('created_at', '>=', $this->desde)
            )
            ->when($this->hasta, fn($q) =>
                $q->whereDate('created_at', '<=', $this->hasta)
            );
    }

    protected function queryMovimientos()
    {
        return $this->aplicarFiltros(Movimiento::with(['producto', 'usuario']))
            ->latest();
    }

    /**
     * Resumen: total de entradas y salidas por producto,
     * respetando los filtros activos.
     */
    public function getTotalesPorProductoProperty()
    {
        return $this->aplicarFiltros(Movimiento::query())
            ->select('producto_id')
            ->selectRaw("SUM(CASE WHEN tipo = 'entrada' THEN cantidad ELSE 0 END) as total_entradas")
            ->selectRaw("SUM(CASE WHEN tipo = 'salida' THEN cantidad ELSE 0 END) as total_salidas")
            ->groupBy('producto_id')
            ->orderBy('producto_id')
            ->with('producto')
            ->get();
    }

    /* =========================
     | EXPORTAR PDF
     ========================= */
    public function exportarPdf()
    {
        $movimientos = $this->queryMovimientos()->get();
        $totales = $this->totalesPorProducto;

        $pdf = Pdf::loadView('reportes.movimientos-pdf', compact('movimientos', 'totales'))
            ->setPaper('a4', 'landscape');

        return response()->streamDownload(
            fn() => print($pdf->output()),
            'reporte-movimientos.pdf'
        );
    }

    /* =========================
     | RENDER
     ========================= */
    public function render()
    {
        return view('livewire.reportes.reportes', [
            'movimientos' => $this->queryMovimientos()->paginate(12),
            'totales' => $this->totalesPorProducto,
        ]);
    }
}
