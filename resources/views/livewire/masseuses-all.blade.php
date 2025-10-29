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
                        <h4>Apellidos</h4>
                    </div>
                    <div class="item__list">
                        <h4>Celular</h4>
                    </div>
                    <div class="item__list">
                        <h4>Acciones</h4>
                    </div>
                </div>
                <div class="row__list">
                    @forelse ($masseuses as $masseuse)
                    <div class="rows__container" id="earring__date">
                        <div class="link__info__list">
                            <a href="{{route('masseuses.show', $masseuse)}}" class="link__list">
                                <div class="item__name">
                                    <p>{{ $masseuse->name }}</p>
                                </div>
                                <div class="item">
                                    <p>{{ $masseuse->last_name }}</p>
                                </div>
                                <div class="item">
                                    <p>{{ $masseuse->phone }}</p>
                                </div>
                            </a>
                            <div class="item__img">
                                <a href="{{route('masseuses.edit', $masseuse)}}"><img src="{{asset('assets/img/edit.svg')}}" alt="edit"></a>
                                <button wire:click="$dispatch('deleteAlert', { id: {{ $masseuse->id }} })" class="btn__delete"><img src="{{asset('assets/img/deleted.svg')}}" alt="deleted"></button>
                            </div>
                        </div>
                        @empty
                        <p class="empty">No hay nada registrado</p>
                    </div>
                    @endforelse
                </div>
	        @elseif  (auth()->user()->role == 'Administrador')
            <div class="list">
                <div class="header__list__admin">
                    <div class="name__list">
                        <h4>Nombre</h4>
                    </div>
                    <div class="item__list">
                        <h4>Apellidos</h4>
                    </div>
                    <div class="item__list">
                        <h4>Celular</h4>
                    </div>
                </div>
                <div class="row__list__admin">
                    @forelse ($masseuses as $masseuse)
                    <div class="rows__container__admin" id="earring__date">
                        <div class="link__info__list__admin">
                            <a href="{{route('masseuses.show', $masseuse)}}" class="link__list">
                                <div class="item__name__admin">
                                    <p>{{ $masseuse->name }}</p>
                                </div>
                                <div class="item__admin">
                                    <p>{{ $masseuse->last_name }}</p>
                                </div>
                                <div class="item__admin">
                                    <p>{{ $masseuse->phone }}</p>
                                </div>
                            </a>
                        </div>
                        @empty
                        <p class="empty">No hay nada registrado</p>
                    </div>
                    @endforelse
                </div>
            @endif
        @endif
        <div class="pagination">
            {{ $masseuses->links('vendor.pagination.bootstrap-4') }}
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