@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/layoutsStyle.css')}}">
@endsection

@section('title', 'Paquetes de yoga')

@section('body')
    <livewire:yoga-all 
    :programs="$programs" />
@endsection

@section('js')
    <script src="{{asset('js/layouts.js')}}"></script>
@endsection