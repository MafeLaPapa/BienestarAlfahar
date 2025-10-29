<div class="container__info">
    <div class="title">
        <h2>Informacion de la cita</h2>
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
            <h4>Tipo de documento:</h4>
            <p>{{$document_type}}</p>
        </div>
        <div class="box__info">
            <h4>Documento:</h4>
            <p>{{$document}}</p>
        </div>
        <div class="box__info">
            <h4>Correo:</h4>
            <p>{{$email}}</p>
        </div>
        <div class="box__info">
            <h4>Celular:</h4>
            <p>{{$phone}}</p>
        </div>
        <div class="box__info">
            <h4>Fecha:</h4>
            <p>{{$day}}</p>
        </div>
        <div class="box__info">
            <h4>Hora:</h4>
            <p>{{$hour}}</p>
        </div>
        <div class="box__info">
            <h4>Costo:</h4>
            <p>${{$cost}}</p>
        </div>
        <div class="box__info">
            <h4>Duracion:</h4>
            <p>{{$duration}}</p>
        </div>
        <div class="box__info">
            <h4>Másajes:</h4>
            @foreach ($massagesSelected as $massage)
            <label>{{$massage->name}}</label>
            @endforeach
        </div>
        <div class="box__info">
            <h4>Masajístas:</h4>
            @foreach ($masseusesSelected as $masseuse)
            <label>{{$masseuse->name}}</label>
            @endforeach
        </div>
    </div>
    @if (auth()->check())
        @if (auth()->user()->role == 'Jefe')
        <div class="btn__edit">
            <a href="{{route('dates.edit', $date_id)}}" class="btn__edit__a">
                <input class="btn__send" type="submit" value="Editar">
            </a>
        </div>
        @else
        <div class="null"></div>
        @endif
    @endif
</div>
