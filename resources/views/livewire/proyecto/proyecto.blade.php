<div>
    <div>

        <div class="container py-5" style="max-width: 1100px;">

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>
                    <h4 class="fw-bold mb-0">
                        📁 Gestión de Proyectos
                    </h4>

                    <small class="text-muted">
                        Administración de proyectos del sistema
                    </small>
                </div>

            </div>

            {{-- CARD --}}
            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body p-4">

                    {{-- FORM --}}
                    <div class="row g-3 align-items-end">

                        {{-- NOMBRE --}}
                        <div class="col-md-6">

                            <label class="form-label small text-muted">
                                Nombre del proyecto
                            </label>

                            <input type="text" wire:model.defer="nombre"
                                class="form-control form-control-lg rounded-3 border-0 shadow-sm"
                                placeholder="Ej. Proyecto Planta Norte">

                            @error('nombre')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        {{-- ESTADO --}}
                        <div class="col-md-3">

                            <label class="form-label small text-muted">
                                Estado
                            </label>

                            <select wire:model.defer="estado"
                                class="form-control form-control-lg rounded-3 border-0 shadow-sm">
                                <option value="activo">
                                    Activo
                                </option>

                                <option value="finalizado">
                                    Finalizado
                                </option>
                            </select>

                        </div>

                        {{-- BOTÓN --}}
                        <div class="col-md-3">

                            @if ($editando)
                                <button wire:click="actualizar" class="btn btn-primary w-100 rounded-3 h-100">
                                    Actualizar
                                </button>
                            @else
                                <button wire:click="guardar" class="btn btn-dark w-100 rounded-3 h-100">
                                    Guardar
                                </button>
                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- LISTADO --}}
        <div class="container pb-5" style="max-width: 1100px;">

            {{-- FILTROS --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-body p-4">

                    <div class="row g-3">

                        {{-- BUSCAR --}}
                        <div class="col-md-8">

                            <label class="form-label small text-muted">
                                Buscar proyecto
                            </label>

                            <input type="text" wire:model.live="buscar"
                                class="form-control rounded-3 border-0 shadow-sm" placeholder="Buscar...">

                        </div>

                        {{-- FILTRO ESTADO --}}
                        <div class="col-md-4">

                            <label class="form-label small text-muted">
                                Estado
                            </label>

                            <select wire:model.live="filtroEstado" class="form-control rounded-3 border-0 shadow-sm">
                                <option value="">
                                    Todos
                                </option>

                                <option value="activo">
                                    Activos
                                </option>

                                <option value="finalizado">
                                    Finalizados
                                </option>
                            </select>

                        </div>

                    </div>

                </div>

            </div>

            {{-- TABLA --}}
            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table align-middle mb-0">

                            <thead class="table-light">

                                <tr class="text-muted small">

                                    <th class="ps-4">
                                        Proyecto
                                    </th>

                                    <th>
                                        Estado
                                    </th>

                                    <th>
                                        Fecha
                                    </th>

                                    <th class="text-end pe-4">
                                        Acciones
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse ($proyectos as $proyecto)
                                    <tr class="border-top">

                                        {{-- NOMBRE --}}
                                        <td class="ps-4">

                                            <div class="fw-semibold">
                                                {{ $proyecto->nombre }}
                                            </div>

                                        </td>

                                        {{-- ESTADO --}}
                                        <td>

                                            @if ($proyecto->estado === 'activo')
                                                <span class="badge bg-success">
                                                    Activo
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    Finalizado
                                                </span>
                                            @endif

                                        </td>

                                        {{-- FECHA --}}
                                        <td class="small text-muted">

                                            {{ $proyecto->created_at->format('d/m/Y') }}

                                        </td>

                                        {{-- ACCIONES --}}
                                        <td class="text-end pe-4">

                                            <div class="d-flex justify-content-end gap-2">

                                                {{-- EDITAR --}}
                                                <button wire:click="editar({{ $proyecto->id }})"
                                                    class="btn btn-sm btn-light border rounded-3">
                                                    Editar
                                                </button>

                                                {{-- CAMBIAR ESTADO --}}
                                                <button wire:click="cambiarEstado({{ $proyecto->id }})"
                                                    class="btn btn-sm btn-warning rounded-3">
                                                    Estado
                                                </button>

                                                {{-- ELIMINAR --}}
                                                <button wire:click="eliminar({{ $proyecto->id }})"
                                                    class="btn btn-sm btn-danger rounded-3">
                                                    Eliminar
                                                </button>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="4" class="text-center py-5 text-muted">

                                            Sin proyectos registrados

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            {{-- PAGINACIÓN --}}
            <div class="mt-3 px-2">

                {{ $proyectos->links() }}

            </div>

        </div>

    </div>
</div>
