<div class="container__info">
    <div class="title">
        <h2>Informacion del masajista</h2>
    </div>
    <div class="info">
        <div class="box__info">
            <h4>Nombre:</h4>
            <p>{{$name}}</p>
        </div>
        <div class="box__info">
            <h4>Apellido:</h4>
            <p>{{$last_name}}</p>
        </div>
        <div class="box__info">
            <h4>Correo:</h4>
            <p>{{$email}}</p>
        </div>
        <div class="box__info">
            <h4>Celular:</h4>
            <p>{{$phone}}</p>
        </div>
    </div>
    @if (auth()->check())
        @if (auth()->user()->role == 'Jefe')
        <div class="btn__edit">
            <a href="{{route('masseuses.edit', $masseuse_id)}}" class="btn__edit__a">
                <input class="btn__send" type="submit" value="Editar">
            </a>
        </div>
        @else
        <div class="null"></div>
        @endif
    @endif
</div>
