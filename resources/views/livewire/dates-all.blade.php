<div class="list__container">
    <div class="header__lists">
        <livewire:search />
    </div>
    @if (auth()->check())
        @if (auth()->user()->role == 'Jefe')
        <div class="list">
            <div class="header__list">
                <div class="name__list">
                    <h4>Nombre</h4>
                </div>
                <div class="item__list">
                    <h4>Numero de documento</h4>
                </div>
                <div class="item__list">
                    <h4>Costo</h4>
                </div>
                <div class="item__list">
                    <h4>Acciones</h4>
                </div>
            </div>
            <div class="row__list">
                @forelse ($dates as $date)
                <div class="rows__container">
                    <div class="link__info__list">
                        <a href="{{ route('dates.show', $date) }}" class="link__list">
                            <div class="item__name">
                                <p>{{ $date->name }}</p>
                            </div>
                            <div class="item">
                                <p>{{ $date->document }}</p>
                            </div>
                            <div class="item">
                                <p>${{ $date->cost }}</p>
                            </div>
                        </a>
                        <div class="item__img">
                            <a href="{{ route('dates.edit', $date) }}"><img src="{{ asset('assets/img/edit.svg') }}" alt="edit"></a>
                            <button wire:click="$dispatch('deleteAlert', { id: {{ $date->id }} })" class="btn__delete"><img src="{{ asset('assets/img/deleted.svg') }}" alt="deleted"></button>
                        </div>
                    </div>
                </div>
                @empty
                <p class="empty">Aún no hay nada registrado</p>
                @endforelse
            </div>
        @elseif  (auth()->user()->role == 'Administrador')
        <div class="list">
            <div class="header__list__admin">
                <div class="name__list">
                    <h4>Nombre</h4>
                </div>
                <div class="item__list">
                    <h4>Numero de documento</h4>
                </div>
                <div class="item__list">
                    <h4>Costo</h4>
                </div>
            </div>
            <div class="row__list__admin">
                @forelse ($dates as $date)
                <div class="rows__container__admin">
                    <div class="link__info__list__admin">
                        <a href="{{ route('dates.show', $date) }}" class="link__list">
                            <div class="item__name__admin">
                                <p>{{ $date->name }}</p>
                            </div>
                            <div class="item__admin">
                                <p>{{ $date->document }}</p>
                            </div>
                            <div class="item__admin">
                                <p>${{ $date->cost }}</p>
                            </div>
                        </a>
                    </div>
                </div>
                @empty
                <p class="empty">Aún no hay nada registrado</p>
                @endforelse
            </div>
        @endif
    @endif
        <div class="pagination">
            {{ $dates->links('vendor.pagination.bootstrap-4') }}
        </div>
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 

    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('deleteAlert', ({ id }) => {
                Swal.fire({
                    title: "¿Seguro que quieres eliminar?",
                    text: "Esta accion no se puede revertir",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "rgba(20, 34, 111)",
                    cancelButtonColor: "rgba(224, 99, 14)",
                    confirmButtonText: "Si, ¡Eliminar!",
                    cancelButtonText: "Cancelar",
                }).then((result) => {
                    if (result.isConfirmed) {

                        @this.call('delete', ({ id }));

                        Swal.fire({
                        title: "¡Eliminado!",
                        text: "La accion se ha realizado correctamente",
                        icon: "success",
                        confirmButtonColor: "rgba(20, 34, 111)",
                        });
                    }
                });
            })
        })
    </script>
@endpush