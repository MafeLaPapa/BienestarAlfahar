@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/layoutsStyle.css')}}">
@endsection

@section('title', 'Informacion del masajista')

@section('body')
    <livewire:yoga-show 
    :program="$program" />
@endsection

@section('js')
    <script src="{{asset('js/layouts.js')}}"></script>
@endsection