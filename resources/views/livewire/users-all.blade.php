<div class="list__container">
    <div class="header__lists">
        <livewire:search />
    </div>
    <div class="list">
        <div class="header__list">
            <div class="name__list">
                <h4>Nombre</h4>
            </div>
            <div class="item__list">
                <h4>Apellidos</h4>
            </div>
            <div class="item__list">
                <h4>Rol</h4>
            </div>
            <div class="item__list">
                <h4>Acciones</h4>
            </div>
        </div>
        <div class="row__list">
            @forelse ($users as $user)
            <div class="rows__container" id="earring__date">
                <div class="link__info__list">
                    <a href="{{route('users.show', $user)}}" class="link__list">
                        <div class="item__name">
                            <p>{{ $user->name }}</p>
                        </div>
                        <div class="item">
                            <p>{{ $user->last_name }}</p>
                        </div>
                        <div class="item">
                            <p>{{ $user->role }}</p>
                        </div>
                    </a>
                    <div class="item__img">
                        <button wire:click="$dispatch('deleteAlert', { id: {{ $user->id }} })" class="btn__delete"><img src="{{asset('assets/img/deleted.svg')}}" alt="deleted"></button>
                    </div>
                </div>
                @empty
                <p class="empty">No hay nada registrado</p>
            </div>
            @endforelse
        </div>
        <div class="pagination">
            {{ $users->links('vendor.pagination.bootstrap-4') }}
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