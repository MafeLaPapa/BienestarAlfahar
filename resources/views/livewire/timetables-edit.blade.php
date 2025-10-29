<div class="new__form">
    <div class="title">
        <h2>Editar horarios</h2>
    </div>
    <div class="form">
        <form id="edit" method="POST" wire:submit.prevent='edit' novalidate>
            @method('PUT')
            @csrf
            @foreach ($days as $index => $day)
                <div class="day__form">
                    <div class="day__title">
                        <h4>{{ $day }}:</h4>
                        <input type="hidden" wire:model="days.{{ $index }}" value="{{ $day }}">
                    </div>
                    <div class="time__form">
                        <div class="field__form">
                            <label>Hora de inicio:</label>
                            <input class="user__input" type="time" wire:model="start_times.{{ $index }}">
                            @error('start_times.' . $index)
                                <p><livewire:alerts :message="$message" /></p>
                            @enderror
                        </div>
                        <div class="field__form">
                            <label>Hora de fin:</label>
                            <input class="user__input" type="time" wire:model="end_times.{{ $index }}">
                            @error('end_times.' . $index)
                                <p><livewire:alerts :message="$message" /></p>
                            @enderror
                        </div>
                    </div>
                </div>
            @endforeach
        </form>
        <div class="btn__new">
            <button form="edit" type="submit">Editar</button>
        </div>
    </div>
</div>

