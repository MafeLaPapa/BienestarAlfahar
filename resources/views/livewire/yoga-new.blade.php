<div>
    <div class="new__form">
        <div class="title">
            <h2>Agregar paquete de yoga</h2>
        </div>
        <div class="form">
            <form id="new" method="POST" wire:submit.prevent='create' novalidate>
                @csrf
                <div class="field__form">
                    <label for="package">Paquete:</label>
                    <input id="package" class="user__input" type="text" wire:model="package" value="{{old('package')}}">
                    @error('package')
                    <p><livewire:alerts :message="$message" /></p>
                    @enderror
                </div>
                <div class="field__form">
                    <label for="sessions">Sesiones:</label>
                    <input id="sessions" class="user__input" type="text" wire:model="sessions" value="{{old('sessions')}}">
                    @error('sessions')
                    <p><livewire:alerts :message="$message" /></p>
                    @enderror
                </div>
                <div class="field__form">
                    <label>Duración:</label>
                    <input class="user__input" type="text" wire:model="duration" value="{{old('duration')}}">
                    @error('duration')
                    <p><livewire:alerts :message="$message" /></p>
                    @enderror
                </div>
                <div class="field__form">
                    <label>Costo:</label>
                    <input class="user__input" type="decimal" wire:model="cost" value="{{old('cost')}}">
                    @error('cost')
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
