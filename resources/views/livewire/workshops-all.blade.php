<div class="list__container">
    <div class="header__lists">
        <livewire:search />
    </div>
    <div class="list">
        @if (auth()->check())
            @if (auth()->user()->role == 'Jefe')
            <div class="header__list">
                <div class="name__list">
                    <h4>Nombre del cliente</h4>
                </div>
                <div class="item__list">
                    <h4>Paquete</h4>
                </div>
                <div class="item__list">
                    <h4>Costo</h4>
                </div>
                <div class="item__list">
                    <h4>Acciones</h4>
                </div>
            </div>
            <div class="row__list">
                @forelse ($workshops as $workshop)
                <div class="rows__container" id="earring__date">
                    <div class="link__info__list">
                        <a href="{{ route('workshops.show', $workshop) }}" class="link__list">
                            <div class="item__name">
                                <p>{{ $workshop->name }}</p>
                            </div>
                            <div class="item">
                                <p>{{ $workshop->program->package }}</p>
                            </div>
                            <div class="item">
                                <p>${{ $workshop->program->cost }}</p>
                            </div>
                        </a>
                        <div class="item__img">
                            <a href="{{ route('workshops.edit', $workshop) }}"><img src="{{ asset('assets/img/edit.svg') }}" alt="edit"></a>
                            <button wire:click="$dispatch('deleteAlert', { id: {{ $workshop->id }} })" class="btn__delete"><img src="{{ asset('assets/img/deleted.svg') }}" alt="deleted"></button>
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
                    <h4>Nombre del cliente</h4>
                </div>
                <div class="item__list">
                    <h4>Paquete</h4>
                </div>
                <div class="item__list">
                    <h4>Costo</h4>
                </div>
            </div>
            <div class="row__list__admin">
                @forelse ($workshops as $workshop)
                <div class="rows__container__admin" id="earring__date">
                    <div class="link__info__list__admin">
                        <a href="{{ route('workshops.show', $workshop) }}" class="link__list">
                            <div class="item__name__admin">
                                <p>{{ $workshop->name }}</p>
                            </div>
                            <div class="item__admin">
                                <p>{{ $workshop->program->package }}</p>
                            </div>
                            <div class="item__admin">
                                <p>${{ $workshop->program->cost }}</p>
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
            {{ $workshops->links('vendor.pagination.bootstrap-4') }}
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
