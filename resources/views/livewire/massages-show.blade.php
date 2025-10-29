<div class="container__info">
    <div class="title">
        <h2>Informacion del másaje</h2>
    </div>
    <div class="info">
        <div class="info__container">
            <div class="box__info">
                <h4>Nombre:</h4>
                <p>{{$name}}</p>
            </div>
            <div class="box__info">
                <h4>Costo:</h4>
                <p>{{$cost}}</p>
            </div>
            <div class="box__info">
                <h4>Duración:</h4>
                <p>{{$duration}}</p>
            </div>
        </div>
        <div>
            <div class="box__info" id="description">
                <h4>Descripcion</h4>
                <p class="description__text">{{$description}}</p>
            </div>
        </div>
    </div>
    @if (auth()->check())
        @if (auth()->user()->role == 'Jefe')
        <div class="btn__edit">
            <a href="{{route('massages.edit', $massage_id)}}" class="btn__edit__a">
                <input class="btn__send" type="submit" value="Editar">
            </a>
        </div>
        @else
        <div class="null"></div>
        @endif
    @endif
</div>
