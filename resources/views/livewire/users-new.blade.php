<div>
    <div class="new__form">
        <div class="title">
            <h2>Agregar usuario</h2>
        </div>
        <div class="form">
            <form id="new" method="POST" wire:submit.prevent='create' novalidate>
                @csrf
                <div class="field__form">
                    <label for="name">Nombre:</label>
                    <input id="name" class="user__input" type="text" wire:model="name" value="{{ old('name') }}">
                    @error('name')
                    <p><livewire:alerts :message="$message" /></p>
                    @enderror
                </div>
                <div class="field__form">
                    <label for="last_name">Apellido:</label>
                    <input id="last_name" class="user__input" type="text" wire:model="last_name" value="{{ old('last_name') }}">
                    @error('last_name')
                    <p><livewire:alerts :message="$message" /></p>
                    @enderror
                </div>
                <div class="field__form">
                    <label for="email">Correo:</label>
                    <input id="email" class="user__input" type="email" wire:model="email" value="{{ old('email') }}">
                    @error('email')
                    <p><livewire:alerts :message="$message" /></p>
                    @enderror
                </div>
                <div class="field__form">
                    <label for="role">Rol:</label>
                    <select id="role" class="user__input" wire:model="role">
                        <option value="" disabled selected hidden>Seleccione un rol</option>
                        <option value="Jefe">Jefe</option>
                        <option value="Administrador">Administrador</option>
                    </select>
                    @error('role')
                    <p><livewire:alerts :message="$message" /></p>
                    @enderror
                </div>
                <div class="field__form">
                    <label for="password">Contraseña:</label>
                    <input id="pssword" class="user__input" type="password" wire:model="password">
                    @error('password')
                    <p><livewire:alerts :message="$message" /></p>
                    @enderror
                </div>
                <div class="field__form">
                    <label for="password_confirmation">Confirmar contraseña:</label>
                    <input id="password_confirmation" class="user__input" type="password" wire:model="password_confirmation">
                </div>
            </form>
            <div class="btn__new">
                <button form="new" type="submit">Agregar</button>
            </div>
        </div>
    </div>
</div>
