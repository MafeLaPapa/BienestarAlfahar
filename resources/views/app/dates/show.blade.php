@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/layoutsStyle.css')}}">
@endsection

@section('title', 'Informacion de la cita')

@section('body')
    <livewire:dates-show 
    :date="$date" />
@endsection

@section('js')
    <script src="{{asset('js/layouts.js')}}"></script>
@endsection