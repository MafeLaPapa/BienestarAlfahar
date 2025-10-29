@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/layoutsStyle.css')}}">
@endsection

@section('title', 'Informacion general')

@section('body')
    <livewire:info-all 
    :infos="$infos" />
@endsection

@section('js')
    <script src="{{asset('js/layouts.js')}}"></script>
@endsection