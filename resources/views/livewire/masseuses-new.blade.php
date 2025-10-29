<div>
    <div class="new__form">
        <div class="title">
            <h2>Agregar masajista</h2>
        </div>
        <div class="form">
            <form id="new" method="POST" wire:submit.prevent='create' novalidate>
                @csrf
                <div class="field__form">
                    <label for="name">Nombre:</label>
                    <input id="name" class="user__input" type="text" wire:model="name" value="{{old('name')}}">
                    @error('name')
                    <p><livewire:alerts :message="$message" /></p>
                    @enderror
                </div>
                <div class="field__form">
                    <label for="last_name">Apellido:</label>
                    <input id="last_name" class="user__input" type="text" wire:model="last_name" value="{{old('last_name')}}">
                    @error('last_name')
                    <p><livewire:alerts :message="$message" /></p>
                    @enderror
                </div>
                <div class="field__form">
                    <label for="email">Correo:</label>
                    <input id="email" class="user__input" type="email" wire:model="email" value="{{old('email')}}">
                    @error('email')
                    <p><livewire:alerts :message="$message" /></p>
                    @enderror
                </div>
                <div class="field__form">
                    <label for="phone">Celular:</label>
                    <input id="phone" class="user__input" type="number" wire:model="phone" value="{{old('phone')}}">
                    @error('phone')
                    <p><livewire:alerts :message="$message" /></p>
                    @enderror
                </div>
            </form>
            <div class="btn__new">
                <button form="new" type="submit">Agregar</button>
            </div>
        </div>
    </div>
</div>
