<div class="list__container">
    <div class="header__lists">
        <livewire:search />
    </div>
    <div class="list">
        @if (auth()->check())
            @if (auth()->user()->role == 'Jefe')
            <div class="header__list">
                <div class="name__list">
                    <h4>Paquete</h4>
                </div>
                <div class="item__list">
                    <h4>Sesiones</h4>
                </div>
                <div class="item__list">
                    <h4>Costo</h4>
                </div>
                <div class="item__list">
                    <h4>Acciones</h4>
                </div>
            </div>
            <div class="row__list">
                @forelse ($programs as $program)
                <div class="rows__container" id="earring__date">
                    <div class="link__info__list">
                        <a href="{{ route('programs.show', $program) }}" class="link__list">
                            <div class="item__name">
                                <p>{{ $program->package }}</p>
                            </div>
                            <div class="item">
                                <p>{{ $program->sessions }}</p>
                            </div>
                            <div class="item">
                                <p>${{ $program->cost }}</p>
                            </div>
                        </a>
                        <div class="item__img">
                            <a href="{{ route('programs.edit', $program) }}"><img src="{{ asset('assets/img/edit.svg') }}" alt="edit"></a>
                            <button wire:click="$dispatch('deleteAlert', {{ $program->id }} )" class="btn__delete"><img src="{{ asset('assets/img/deleted.svg') }}" alt="deleted"></button>
                        </div>
                    </div>
                    @empty
                    <p class="empty">Aún no hay nada registrado</p>
                </div>
                @endforelse
            </div>
	        @elseif  (auth()->user()->role == 'Administrador')
            <div class="header__list__admin">
                <div class="name__list">
                    <h4>Paquete</h4>
                </div>
                <div class="item__list">
                    <h4>Sesiones</h4>
                </div>
                <div class="item__list">
                    <h4>Costo</h4>
                </div>
            </div>
            <div class="row__list__admin">
                @forelse ($programs as $program)
                <div class="rows__container__admin" id="earring__date">
                    <div class="link__info__list__admin">
                        <a href="{{ route('programs.show', $program) }}" class="link__list">
                            <div class="item__name__admin">
                                <p>{{ $program->package }}</p>
                            </div>
                            <div class="item__admin">
                                <p>{{ $program->sessions }}</p>
                            </div>
                            <div class="item__admin">
                                <p>${{ $program->cost }}</p>
                            </div>
                        </a>
                    </div>
                    @empty
                    <p class="empty">Aún no hay nada registrado</p>
                </div>
                @endforelse
            </div>
            @endif
        @endif
        <div class="pagination">
            {{ $programs->links('vendor.pagination.bootstrap-4') }}
        </div>
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @this.on('deleteAlert', id => {
                Swal.fire({
                    title: '¿Seguro que quieres eliminar?',
                    text: "Esta accion no se puede revertir",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: 'rgba(20, 34, 111)',
                    cancelButtonColor: 'rgba(224, 99, 14)',
                    confirmButtonText: 'Si, ¡Eliminar!',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        @this.call('delete', id);
                        Swal.fire({
                            title: '¡Eliminado!',
                            text: 'Eliminado correctamente',
                            icon: 'success',
                            confirmButtonColor: "rgba(20, 34, 111)",
                        });
                    }
                });
            });
        });
    </script>
@endpush