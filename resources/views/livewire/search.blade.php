<div class="search__list">
    <form wire:submit.prevent='search_bar' class="bar__white">
        <input wire:model='term' id="search" type="text" placeholder="Buscar..." class="search__bar" autocomplete="off">
        <button class="btn__search"><img src="{{asset('assets/img/search.svg')}}" alt="search" class="search"></button>
    </form>
</div>
