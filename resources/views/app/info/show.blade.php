@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/layoutsStyle.css')}}">
@endsection

@section('title', 'Informacion general')

@section('body')
    <livewire:info-show 
    :month="$month"
    :year="$year"/>
@endsection

@section('js')
    <script src="{{asset('js/layouts.js')}}"></script>
@endsection