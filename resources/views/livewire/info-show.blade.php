<div class="container__info">
    <div class="title">
        <h2>Información</h2>

    </div>
    <div class="info">
        <div class="box__info">
            <h4>Total del mes:</h4>
            <p>{{ number_format($totalCost, 2) }}</p>
        </div>
        <div class="box__info">
            <h4>Fecha:</h4>
            <p>{{ ucfirst(Carbon\Carbon::create($year, $month)->locale('es')->translatedFormat('F Y')) }}</p>
        </div>
        <div class="box__info">
            <h4>Costo total de yoga:</h4>
            <p>{{ number_format($totalWorkshopCost, 2) }}</p>
        </div>
        <div class="box__info">
            <h4>Paquetes de yoga:</h4>
            <p>{{ $totalWorkshops }}</p>
        </div>
        <div class="box__info">
            <h4>Costo total de citas de masajes:</h4>
            <p>{{ number_format($totalDateCost, 2) }}</p>
        </div>
        <div class="box__info">
            <h4>Citas de masajes:</h4>
            <p>{{ $totalDates }}</p>
        </div>
    </div>
</div>
