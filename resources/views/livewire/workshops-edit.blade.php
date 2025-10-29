<div class="new__form">
    <div class="title">
        <h2>Editar clase de yoga</h2>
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
                <label for="last_name">Apellido:</label>
                <input id="last_name" class="user__input" type="text" wire:model="last_name" value="{{$last_name}}">
                @error('last_name')
                <p><livewire:alerts :message="$message" /></p>
                @enderror
            </div>
            <div class="field__form">
                <label for="document_type">Tipo de documento:</label>
                <select id="document_type" class="user__input" wire:model="document_type">
                    <option value="" disabled selected hidden>Seleccione un tipo de documento</option>
                    <option value="Cédula de Ciudadanía" @if($document_type == 'Cédula de Ciudadanía') selected @endif>Cédula de Ciudadanía (CC)</option>
                    <option value="Tarjeta de Identidad" @if($document_type == 'Tarjeta de Identidad') selected @endif>Tarjeta de Identidad (TI)</option>
                    <option value="Cédula de Extranjería" @if($document_type == 'Cédula de Extranjería') selected @endif>Cédula de Extranjería (CE)</option>
                </select>
                @error('document_type')
                <p><livewire:alerts :message="$message" /></p>
                @enderror
            </div>
            <div class="field__form">
                <label>Numero de documento:</label>
                <input class="user__input" type="number" wire:model="document" value="{{$document}}">
                @error('document')
                <p><livewire:alerts :message="$message" /></p>
                @enderror
            </div>
            <div class="field__form">
                <label for="email">Correo:</label>
                <input id="email" class="user__input" type="text" wire:model="email" value="{{$email}}">
                @error('email')
                <p><livewire:alerts :message="$message" /></p>
                @enderror
            </div>
            <div class="field__form">
                <label for="phone">Celular:</label>
                <input id="phone" class="user__input" type="number" wire:model="phone" value="{{$phone}}">
                @error('cost')
                <p><livewire:alerts :message="$message" /></p>
                @enderror
            </div>
            <div class="field__form">
                <label for="program_id">Paquetes de yoga:</label><br>
                <select id="program_id" class="user__input" wire:model="program_id">
                    <option value="" disabled selected hidden>Seleccione un paquete</option>
                    @foreach ($programs as $program)
                        <option value="{{$program->id}}" @if($program->id == $program_id) selected @endif>{{$program->package}}</option>
                    @endforeach
                </select>
                @error('program_id')
                <p><livewire:alerts :message="$message" /></p>
                @enderror
            </div>
        </form>
        <div class="btn__new">
            <button form="new" type="submit">Editar</button>
        </div>
    </div>
</div>