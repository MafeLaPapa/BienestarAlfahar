<div class="list__container">
    <div class="header__lists">
        <livewire:search />
    </div>
    <div class="list">
        <div class="header__list">
            <div class="name__list">
                <h4>Fecha</h4>
            </div>
            <div class="item__list">
                <h4>Total del mes</h4>
            </div>
            <div class="item__list">
                <h4>Citas de masaje</h4>
            </div>
            <div class="item__list">
                <h4>Acciones</h4>
            </div>
        </div>
        <div class="row__list">
            @forelse ($balances as $balance)
            <div class="rows__container">
                <div class="link__info__list">
                    <a href="{{ route('infos.show', ['year' => $balance['year'], 'month' => $balance['month']]) }}" class="link__list">
                        <div class="item__name">
                            <p>{{ ucfirst(Carbon\Carbon::create($balance['year'], $balance['month'])->locale('es')->translatedFormat('F Y')) }}</p>
                        </div>
                        <div class="item">
                            <p>{{ number_format($balance['total_cost'], 2) }}</p>
                        </div>
                        <div class="item">
                            <p>{{ $balance['total_dates'] }}</p>
                        </div>
                    </a>
                    <div class="item__end">
                        <p>No disponible</p>
                    </div>
                </div>
            </div>
            @empty
            <p class="empty">Aún no hay nada registrado</p>
            @endforelse
        </div>
    </div>
</div>
