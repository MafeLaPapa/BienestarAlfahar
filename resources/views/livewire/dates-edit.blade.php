<div class="new__form">
    <div class="title">
        <h2>Editar cita</h2>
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
                @error('phone')
                <p><livewire:alerts :message="$message" /></p>
                @enderror
            </div>
            <div class="field__form">
                <label for="day">Fecha:</label>
                <input id="day" class="user__input" type="date" wire:model="day" value="{{$day}}" min="{{ now()->toDateString() }}">
                @error('day')
                <p><livewire:alerts :message="$message" /></p>
                @enderror
            </div>
            <div class="field__form">
                <label for="hour">Hora:</label>
                <input id="hour" class="user__input" type="time" wire:model="hour" value="{{$hour}}">
                @error('hour')
                <p><livewire:alerts :message="$message" /></p>
                @enderror
            </div>
            <div class="field__form">
                <label class="title__check">Seleciona los másajes:</label>
                <div class="field__check">
                    @foreach ($massages as $massage)
                    <div class="check__list">
                        <input class="check__btn" type="checkbox" wire:model="massagesSelected" id="{{$massage->id}}" value="{{$massage->id}}" @if(in_array($massage->id, $massagesSelected)) checked @endif>
                        <label class="item__check" for="{{$massage->id}}">{{$massage->name}}</label>
                    </div>
                    @endforeach
                </div>
                @error('massagesSelected')
                <p><livewire:alerts :message="$message" /></p>
                @enderror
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
                @error('masseusesSelected')
                <p><livewire:alerts :message="$message" /></p>
                @enderror
            </div>
        </form>
        <div class="btn__new">
            <button form="new" type="submit">Editar</button>
        </div>
    </div>
</div>
