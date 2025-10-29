<nav class="nav">
    <ul class="list__nav">
        <li class="list__item__nav list__item__nav--click">
            <div class="list__btn__nav list__btn__nav--click">
                <img src="{{asset('assets/img/agenda.svg')}}" alt="logo-agenda" class="img1__list__nav">
                <a href="#" class="link__nav">Agenda</a>
                <img src="{{asset('assets/img/arrow.svg')}}" alt="arrow" class="list__arrow">
            </div>
            <ul class="list__show">
                <li class="list__inside">
                    <a href="{{route('home')}}" class="link__nav link__nav--inside">Horarios</a>
                </li>
                <li class="list__inside">
                    <a href="{{route('dates.create')}}" class="link__nav link__nav--inside">Agendar nueva cíta</a>
                </li>
                <li class="list__inside">
                    <a href="{{route('workshops.create')}}" class="link__nav link__nav--inside">Agendar sesiones de yoga</a>
                </li>
            </ul>
        </li>
        <li class="list__item__nav list__item__nav--click">
            <div class="list__btn__nav list__btn__nav--click">
                <img src="{{asset('assets/img/dates.svg')}}" alt="logo-dates" class="img1__list__nav">
                <a href="#" class="link__nav">Cítas</a>
                <img src="{{asset('assets/img/arrow.svg')}}" alt="arrow" class="list__arrow">
            </div>
            <ul class="list__show">
                <li class="list__inside">
                    <a href="{{route('dates.index')}}" class="link__nav link__nav--inside">Másajes</a>
                </li>
                <li class="list__inside">
                    <a href="{{route('workshops.index')}}" class="link__nav link__nav--inside">Yoga</a>
                </li>
            </ul>
        </li>
        <li class="list__item__nav list__item__nav--click">
            <div class="list__btn__nav list__btn__nav--click">
                <img src="{{asset('assets/img/massages.svg')}}" alt="logo-massages" class="img1__list__nav">
                <a href="#" class="link__nav">Másajes</a>
                <img src="{{asset('assets/img/arrow.svg')}}" alt="arrow" class="list__arrow">
            </div>
            <ul class="list__show">
                <li class="list__inside">
                    <a href="{{route('massages.index')}}" class="link__nav link__nav--inside">Lista de másajes</a>
                </li>
                <li class="list__inside">
                    <a href="{{route('massages.create')}}" class="link__nav link__nav--inside">Agregar nuevo másaje</a>
                </li>
            </ul>
        </li>
        <li class="list__item__nav list__item__nav--click">
            <div class="list__btn__nav list__btn__nav--click">
                <img src="{{asset('assets/img/heart.svg')}}" alt="logo-massages" class="img1__list__nav">
                <a href="#" class="link__nav">Yoga</a>
                <img src="{{asset('assets/img/arrow.svg')}}" alt="arrow" class="list__arrow">
            </div>
            <ul class="list__show">
                <li class="list__inside">
                    <a href="{{route('programs.index')}}" class="link__nav link__nav--inside">Lista de paquetes de yoga</a>
                </li>
                <li class="list__inside">
                    <a href="{{route('programs.create')}}" class="link__nav link__nav--inside">Agregar nuevo paquete</a>
                </li>
            </ul>
        </li>
        <li class="list__item__nav list__item__nav--click">
            <div class="list__btn__nav list__btn__nav--click">
                <img src="{{asset('assets/img/masseuses.svg')}}" alt="logo-massages" class="img1__list__nav">
                <a href="#" class="link__nav">Masajístas</a>
                <img src="{{asset('assets/img/arrow.svg')}}" alt="arrow" class="list__arrow">
            </div>
            <ul class="list__show">
                <li class="list__inside">
                    <a href="{{route('masseuses.index')}}" class="link__nav link__nav--inside">Lista de masajístas</a>
                </li>
                <li class="list__inside">
                    <a href="{{route('masseuses.create')}}" class="link__nav link__nav--inside">Agregar masajístas</a>
                </li>
            </ul>
        </li>
        <li class="list__item__nav list__item__nav--click">
            <div class="list__btn__nav list__btn__nav--click">
                <img src="{{asset('assets/img/options.svg')}}" alt="logo-options" class="img1__list__nav">
                <a href="#" class="link__nav">Opciones</a>
                <img src="{{asset('assets/img/arrow.svg')}}" alt="arrow" class="list__arrow">
            </div>
            <ul class="list__show">
                <li class="list__inside">
                    <a href="{{route('users.index')}}" class="link__nav link__nav--inside">Usuarios</a>
                </li>
                <li class="list__inside">
                    <a href="{{route('register')}}" class="link__nav link__nav--inside">Agregar usuario</a>
                </li>
                <li class="list__inside">
                    <a href="{{route('infos.index')}}" class="link__nav link__nav--inside">Informacion</a>
                </li>
                <li class="list__inside">
                    <form action="{{route('logout')}}" method="POST" class="form__out">
                        @csrf
                        <button class="link__nav link__nav--inside">Salir</button>
                    </form>
                </li>
            </ul>
        </li>
    </ul>
</nav>