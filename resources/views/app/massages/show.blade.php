@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/layoutsStyle.css')}}">
@endsection

@section('title', 'Informacion del másaje')

@section('body')
    <livewire:massages-show 
    :massage="$massage" />
@endsection

@section('js')
    <script src="{{asset('js/layouts.js')}}"></script>
@endsection