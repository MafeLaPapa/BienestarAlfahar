<div>
    <div class="new__form">
        <div class="title">
            <h2>Agendar clase de yoga</h2>
        </div>
        <div class="form">
            <form id="new" method="POST" wire:submit.prevent='create' novalidate>
                @csrf
                {{-- Datos del cliente --}}
                <div class="field__form">
                    <label>Nombre:</label>
                    <input class="user__input" type="text" wire:model="name" value="{{old('name')}}">
                    @error('name')
                    <p><livewire:alerts :message="$message" /></p>
                    @enderror
                </div>
                <div class="field__form">
                    <label>Apellido:</label>
                    <input class="user__input" type="text" wire:model="last_name" value="{{old('last_name')}}">
                    @error('last_name')
                    <p><livewire:alerts :message="$message" /></p>
                    @enderror
                </div>
                <div class="field__form">
                    <label for="document_type">Tipo de documento:</label>
                    <select id="document_type" class="user__input" wire:model="document_type">
                        <option value="" disabled selected hidden>Seleccione un tipo de documento</option>
                        <option value="Cédula de Ciudadanía">Cédula de Ciudadanía (CC)</option>
                        <option value="Tarjeta de Identidad">Tarjeta de Identidad (TI)</option>
                        <option value="Cédula de Extranjería ">Cédula de Extranjería (CE)</option>
                    </select>
                    @error('document_type')
                    <p><livewire:alerts :message="$message" /></p>
                    @enderror
                </div>
                <div class="field__form">
                    <label>Numero de documento:</label>
                    <input class="user__input" type="number" wire:model="document" value="{{old('document')}}">
                    @error('document')
                    <p><livewire:alerts :message="$message" /></p>
                    @enderror
                </div>
                <div class="field__form">
                    <label>Correo:</label>
                    <input class="user__input" type="email" wire:model="email" value="{{old('email')}}">
                    @error('email')
                    <p><livewire:alerts :message="$message" /></p>
                    @enderror
                </div>
                <div class="field__form">
                    <label>Celular:</label>
                    <input class="user__input" type="number" wire:model="phone" value="{{old('phone')}}">
                    @error('phone')
                    <p><livewire:alerts :message="$message" /></p>
                    @enderror
                </div>
                {{-- Datos del paquete --}}
                <div class="field__form">
                    <label for="program_id">Paquetes de yoga:</label><br>
                    <select id="program_id" class="user__input" wire:model="program_id">
                        <option value="" disabled selected hidden>Seleccione un paquete</option>
                        @foreach ($programs as $program)
                            <option value="{{$program->id}}">{{$program->package}}</option>
                        @endforeach
                    </select>
                    @error('program_id')
                    <p><livewire:alerts :message="$message" /></p>
                    @enderror
                </div>
            </form>
            <div class="btn__new">
                <button class="date" form="new" type="submit">Agregar</button>
            </div>
        </div>
    </div>
</div>
