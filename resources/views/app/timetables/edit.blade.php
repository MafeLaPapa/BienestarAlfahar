@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/timetablesStyle.css')}}">
@endsection

@section('title', 'Editar horarios')

@section('body')
    <livewire:timetables-edit
    :timetables="$timetables"
    :masseuse="$masseuse->id" />
@endsection

@section('js')
    <script src="{{asset('js/layouts.js')}}"></script>
@endsection