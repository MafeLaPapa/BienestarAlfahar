<div class="container__info">
    <div class="title">
        <h2>Informacion del paquete de yoga</h2>
    </div>
    <div class="info">
        <div class="box__info">
            <h4>Paquete:</h4>
            <p>{{$package}}</p>
        </div>
        <div class="box__info">
            <h4>Sesiones:</h4>
            <p>{{$sessions}}</p>
        </div>
        <div class="box__info">
            <h4>Duracion:</h4>
            <p>{{$duration}}</p>
        </div>
        <div class="box__info">
            <h4>Costo:</h4>
            <p>{{$cost}}</p>
        </div>
    </div>
    @if (auth()->check())
        @if (auth()->user()->role == 'Jefe')
        <div class="btn__edit">
            <a href="{{route('programs.edit', $program_id)}}" class="btn__edit__a">
                <input class="btn__send" type="submit" value="Editar">
            </a>
        </div>
        @else
        <div class="null"></div>
        @endif
    @endif
</div>
