<div>
    <div class="new__form">
        <div class="title">
            <h2>Agendar cita</h2>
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
                        <option value="" disabled hidden>Seleccione un tipo de documento</option>
                        <option value="Cédula de Ciudadanía">Cédula de Ciudadanía (CC)</option>
                        <option value="Tarjeta de Identidad">Tarjeta de Identidad (TI)</option>
                        <option value="Cédula de Extranjería">Cédula de Extranjería (CE)</option>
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
                {{-- Datos de la cita --}}
                <div class="field__form">
                    <label>Fecha:</label>
                    <input class="user__input" type="date" wire:model="day" value="{{old('day')}}" min="{{ now()->toDateString() }}">
                    @error('day')
                    <p><livewire:alerts :message="$message" /></p>
                    @enderror
                </div>
                <div class="field__form">
                <label>Hora:</label>
                <select class="user__input" wire:model="hour">
                    <option value="" disabled hidden>Seleccione una hora</option>
                    @foreach ($hourOptions as $option)
                        <option value="{{ $option['value'] }}" {{ old('hour') == $option['value'] ? 'selected' : '' }}>
                            {{ $option['label'] }}
                        </option>
                    @endforeach
                </select>
                @error('hour')
                <p><livewire:alerts :message="$message" /></p>
                @enderror
                </div>
                <div class="field__form">
                    <label class="title__check">Seleciona los masajes:</label>
                    <div class="field__check">
                        @foreach ($massages as $massage)
                        <div class="check__list">
                            <input class="check__btn" type="checkbox" wire:model="massagesSelected" id="{{$massage->id}}" value="{{$massage->id}}">
                            <label class="item__check" for="{{$massage->id}}">{{$massage->name}}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="field__form">
                    <label class="title__check">Seleciona los masajístas:</label>
                    <div class="field__check">
                        @foreach ($masseuses as $masseuse)
                        <div class="check__list">
                            <input class="check__btn" type="checkbox" wire:model="masseusesSelected" id="{{$masseuse->id}}" value="{{$masseuse->id}}">
                            <label class="item__check" for="{{$masseuse->id}}">{{$masseuse->name}}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
                  @error('masseusesSelected')
                <p><livewire:alerts :message="$message" /></p>
                @enderror
            </form>
            <div class="btn__new">
                <button class="date" form="new" type="submit">Agregar</button>
            </div>
        </div>
    </div>
</div>
