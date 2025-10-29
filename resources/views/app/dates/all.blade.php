@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/layoutsStyle.css')}}">
@endsection

@section('title', 'Todas las citas')

@section('body')
    <livewire:dates-all 
    :dates="$dates" />
@endsection

@section('js')
    <script src="{{asset('js/layouts.js')}}"></script>
@endsection