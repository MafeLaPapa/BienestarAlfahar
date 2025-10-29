@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/timetablesStyle.css')}}">
@endsection

@section('title', 'Horarios')

@section('body')
<div class="show__container__week">
    <div class="container__week">
        <div class="container__days">
            <div class="container__day" data-day="lunes">Lunes</div>
            <div class="container__day" data-day="martes">Martes</div>
            <div class="container__day" data-day="miércoles">Miércoles</div>
            <div class="container__day" data-day="jueves">Jueves</div>
            <div class="container__day" data-day="viernes">Viernes</div>
            <div class="container__day" data-day="sábado">Sábado</div>
            <div class="container__day" data-day="domingo">Domingo</div>
        </div>
        <div class="container__screen" id="container__screen">
            <div class="container2__screen">
                <p id="container__screen_text">Pasa el mouse sobre un día para ver los horarios</p>
            </div>
        </div>
    </div>
</div>

<livewire:timetables-index 
:masseuse="$masseuse" />
@endsection

@section('js')
    <script src="{{asset('js/timetables.js')}}"></script>
    <script>
        const timetables = @json($timetables);
    </script>
@endsection