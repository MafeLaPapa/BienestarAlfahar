<div class="new__form">
    <div class="title">
        <h2>Editar paquete de yoga</h2>
    </div>
    <div class="form">
        <form id="new" method="POST" wire:submit.prevent='edit' novalidate>
            @method('PUT')
            @csrf
            <div class="field__form">
                <label for="package">Paquete:</label>
                <input id="package" class="user__input" type="text" wire:model="package" value="{{$package}}">
                @error('package')
                <p><livewire:alerts :message="$message" /></p>
                @enderror
            </div>
            <div class="field__form">
                <label for="sessions">Sesiones:</label>
                <input id="sessions" class="user__input" type="text" wire:model="sessions" value="{{$sessions}}">
                @error('sessions')
                <p><livewire:alerts :message="$message" /></p>
                @enderror
            </div>
            <div class="field__form">
                <label for="duration">Duración:</label>
                <input id="duration" class="user__input" type="text" wire:model="duration" value="{{$duration}}">
                @error('duration')
                <p><livewire:alerts :message="$message" /></p>
                @enderror
            </div>
            <div class="field__form">
                <label for="cost">Costo:</label>
                <input id="cost" class="user__input" type="decimal" wire:model="cost" value="{{$cost}}">
                @error('cost')
                <p><livewire:alerts :message="$message" /></p>
                @enderror
            </div>
        </form>
        <div class="btn__new">
            <button form="new" type="submit">Editar</button>
        </div>
    </div>
</div>
