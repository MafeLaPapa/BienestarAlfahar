@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/timetablesStyle.css')}}">
@endsection

@section('title', 'Agregar horarios')

@section('body')
    <livewire:timetables-new :masseuse="$masseuse"/>
@endsection

@section('js')
    <script src="{{asset('js/timetables.js')}}"></script>
    <script src="{{ asset('js/layouts.js') }}"></script>
@endsection