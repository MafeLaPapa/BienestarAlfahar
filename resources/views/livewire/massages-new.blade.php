<div class="new__form">
    <div class="title">
        <h2>Agregar másaje</h2>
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
                <label for="description" >Descripción:</label>
                <textarea id="description" class="user__input" wire:model="description" rows="4">{{old('description')}}</textarea>
                @error('description')
                <p><livewire:alerts :message="$message" /></p>
                @enderror
            </div>
            <div class="field__form">
                <label>Duración (HH:MM:SS):</label>
                <input class="user__input" type="text" wire:model="duration" value="{{old('duration')}}" placeholder="00:00:00">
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
            <button form="new">Agregar</button>
        </div>
    </div>
</div>
