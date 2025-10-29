<div class="list__container">
    <div class="header__lists">
        <livewire:search />
    </div>
    <div class="list">
        @if (auth()->check())
            @if (auth()->user()->role == 'Jefe')
            <div class="header__list">
                <div class="name__list">
                    <h4>Nombre</h4>
                </div>
                <div class="item__list">
                    <h4>Apellidos</h4>
                </div>
                <div class="item__list">
                    <h4>Celular</h4>
                </div>
                <div class="item__list">
                    <h4>Acciones</h4>
                </div>
            </div>
            <div class="row__list">
                @forelse ($masseuses as $masseuse)
                <div class="rows__container" id="earring__date">
                    <div class="link__info__list">
                        <a href="{{route('timetables.index', $masseuse)}}" class="link__list">
                            <div class="item__name">
                                <p>{{ $masseuse->name }}</p>
                            </div>
                            <div class="item">
                                <p>{{ $masseuse->last_name }}</p>
                            </div>
                            <div class="item">
                                <p>{{ $masseuse->phone }}</p>
                            </div>
                        </a>
                        <div class="item__img">
                            @if ($masseuse->timetables->isNotEmpty())
                                <a href="{{route('timetables.edit', $masseuse)}}"><img src="{{asset('assets/img/edit.svg')}}" alt="edit"></a>
                            @else
                                <a href="{{route('timetables.create', $masseuse)}}"><img src="{{asset('assets/img/add.svg')}}" alt="add"></a>
                            @endif
                        </div>
                    </div>
                    @empty
                        <p class="empty">No hay nada registrado</p>
                    @endforelse
                </div>
            </div>
            @elseif  (auth()->user()->role == 'Administrador')
            <div class="header__list__admin">
                <div class="name__list">
                    <h4>Nombre</h4>
                </div>
                <div class="item__list">
                    <h4>Apellidos</h4>
                </div>
                <div class="item__list">
                    <h4>Celular</h4>
                </div>
            </div>
            <div class="row__list__admin">
                @forelse ($masseuses as $masseuse)
                <div class="rows__container__admin" id="earring__date">
                    <div class="link__info__list__admin">
                        <a href="{{route('timetables.index', $masseuse)}}" class="link__list">
                            <div class="item__name__admin">
                                <p>{{ $masseuse->name }}</p>
                            </div>
                            <div class="item__admin">
                                <p>{{ $masseuse->last_name }}</p>
                            </div>
                            <div class="item__admin">
                                <p>{{ $masseuse->phone }}</p>
                            </div>
                        </a>
                    </div>
                    @empty
                        <p class="empty">No hay nada registrado</p>
                    @endforelse
                </div>
            </div>
            @endif
        @endif
            <div class="pagination">
                {{ $masseuses->links('vendor.pagination.bootstrap-4') }}
            </div>
        </div>
    </div>
</div>