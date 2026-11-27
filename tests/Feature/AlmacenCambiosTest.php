<?php

namespace Tests\Feature;

use App\Livewire\Movimientos\Movimientos;
use App\Livewire\Productos\Productos;
use App\Livewire\Reportes\Reportes;
use App\Livewire\Trabajador\Trabajador;
use App\Models\Movimiento;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AlmacenCambiosTest extends TestCase
{
    use RefreshDatabase;

    private function usuario(): User
    {
        return User::create([
            'name' => 'Almacenero',
            'email' => 'almacen@test.com',
            'dni' => '12345678',
            'telefono' => '999999999',
            'tipo' => 'ALMACENERO',
            'estado' => 'ACTIVO',
            'password' => bcrypt('secret'),
        ]);
    }

    public function test_registrar_producto_con_stock_crea_entrada_en_kardex(): void
    {
        $this->actingAs($this->usuario());

        Livewire::test(Productos::class)
            ->set('nombre', 'Guantes de badana')
            ->set('marca', 'Truper')
            ->set('numero_serie', 'SN-001')
            ->set('color', 'Rojo')
            ->set('tipo', 'consumible')
            ->set('unidad', 'par')
            ->set('stock', 15)
            ->call('guardar')
            ->assertHasNoErrors();

        $producto = Producto::where('nombre', 'Guantes de badana')->firstOrFail();
        $this->assertSame('Truper', $producto->marca);
        $this->assertSame('par', $producto->unidad);

        $this->assertDatabaseHas('movimientos', [
            'producto_id' => $producto->id,
            'tipo' => 'entrada',
            'cantidad' => 15,
            'stock_anterior' => 0,
            'stock_resultante' => 15,
        ]);
    }

    public function test_registrar_producto_sin_stock_no_crea_movimiento(): void
    {
        $this->actingAs($this->usuario());

        Livewire::test(Productos::class)
            ->set('nombre', 'Clavos')
            ->set('tipo', 'consumible')
            ->set('unidad', 'unidad')
            ->set('stock', 0)
            ->call('guardar')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('movimientos', 0);
    }

    public function test_busca_producto_por_marca_en_movimientos(): void
    {
        $this->actingAs($this->usuario());

        Producto::create([
            'codigo' => 'SM-00001',
            'nombre' => 'Amoladora',
            'marca' => 'Bosch',
            'tipo' => 'retornable',
            'unidad' => 'unidad',
            'stock' => 3,
            'estado' => true,
        ]);

        Livewire::test(Movimientos::class)
            ->set('buscarProductoRegistro', 'Bosch')
            ->assertSee('Amoladora');
    }

    public function test_registrar_trabajador_sin_email_ni_password(): void
    {
        $this->actingAs($this->usuario());

        Livewire::test(Trabajador::class)
            ->call('crear')
            ->set('name', 'Juan Perez')
            ->set('dni', '87654321')
            ->set('telefono', '988877766')
            ->set('tipo_form', 'OPERADOR')
            ->set('estado_form', 'ACTIVO')
            ->call('guardar')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('users', [
            'name' => 'Juan Perez',
            'dni' => '87654321',
            'email' => null,
            'password' => null,
        ]);
    }

    public function test_reportes_muestra_totales_por_producto(): void
    {
        $u = $this->usuario();

        $p = Producto::create([
            'codigo' => 'SM-00002',
            'nombre' => 'Guantes',
            'tipo' => 'consumible',
            'unidad' => 'par',
            'stock' => 0,
            'estado' => true,
        ]);

        Movimiento::create([
            'producto_id' => $p->id,
            'user_id' => $u->id,
            'tipo' => 'entrada',
            'cantidad' => 10,
            'stock_anterior' => 0,
            'stock_resultante' => 10,
            'orden_compra_numero' => 'INICIAL',
            'proyecto_nombre' => 'PROYECTO X',
        ]);

        Movimiento::create([
            'producto_id' => $p->id,
            'user_id' => $u->id,
            'tipo' => 'salida',
            'cantidad' => 4,
            'stock_anterior' => 10,
            'stock_resultante' => 6,
            'orden_compra_numero' => 'INICIAL',
            'proyecto_nombre' => 'PROYECTO X',
        ]);

        Livewire::test(Reportes::class)
            ->assertViewHas('totales', function ($totales) {
                $row = $totales->first();

                return $row !== null
                    && (int) $row->total_entradas === 10
                    && (int) $row->total_salidas === 4;
            });
    }
}
