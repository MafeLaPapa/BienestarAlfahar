<div>
    <div class="gray">
        <div class="new__form">
            <div class="title">
                <h2>Agregar horarios</h2>
            </div>
            <div class="form">
                <form id="new" method="POST" wire:submit.prevent='create' novalidate>
                    @csrf
                    @foreach (['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'] as $index => $day)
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
                    <button form="new" type="submit">Agregar</button>
                </div>
            </div>
        </div>
    </div>
</div>
