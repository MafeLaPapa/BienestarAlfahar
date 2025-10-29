<div class="new__form">
    <div class="title">
        <h2>Editar másaje</h2>
    </div>
    <div class="form">
        <form id="new" method="POST" wire:submit.prevent='edit' novalidate>
            @method('PUT')
            @csrf
            <div class="field__form">
                <label for="name">Nombre:</label>
                <input id="name" class="user__input" type="text" wire:model="name" value="{{$name}}">
                @error('name')
                <p><livewire:alerts :message="$message" /></p>
                @enderror
            </div>
            <div class="field__form">
                <label for="description">Descripción:</label>
                <textarea id="description" class="user__input" wire:model="description" rows="4">{{$description}}</textarea>
                @error('description')
                <p><livewire:alerts :message="$message" /></p>
                @enderror
            </div>
            <div class="field__form">
                <label for="duration">Duración (HH:MM:SS):</label>
                <input id="duration" class="user__input" type="string" wire:model="duration" value="{{$duration}}" placeholder="00:00:00">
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