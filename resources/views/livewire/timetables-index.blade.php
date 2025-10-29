<div class="container__hours">
    <div class="container__btn__hours">
        <div class="container__title__center">
            <h4 class="title__btn__hours">
                Buscar fecha
            </h4>
        </div>
        <form wire:submit.prevent='search_bar' class="btn__hours">
            <input type="date" class="date__hours" wire:model='term' required>
            <button type="submit" class="search__hours">
                <img src="{{asset('assets/img/search.svg')}}" alt="search">
            </button>
        </form>
    </div>
    <div class="row__list">
        @forelse ($dates as $date)
        <div class="rows__container">
            <div class="link__info__list">
                <a href="{{ route('dates.show', $date) }}" class="link__list">
                    <div class="item__name">
                        <p>{{ $date->name }}</p>
                    </div>
                    <div class="item">
                        <p>{{ $date->day }}</p>
                    </div>
                    <div class="item">
                        <p>{{ $date->hour }}</p>
                    </div>
                </a>
            </div>
        </div>
        @empty
        <p class="empty">No hay nada registrado</p>
        @endforelse
    </div>
    <div class="pagination">
        {{ $dates->links('vendor.pagination.bootstrap-4') }}
    </div>
</div>
