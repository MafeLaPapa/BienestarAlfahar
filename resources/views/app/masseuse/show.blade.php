@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/layoutsStyle.css')}}">
@endsection

@section('title', 'Informacion del masajista')

@section('body')
    <livewire:masseuses-show
    :masseuse="$masseuse" />
@endsection

@section('js')
    <script src="{{asset('js/layouts.js')}}"></script>
@endsection