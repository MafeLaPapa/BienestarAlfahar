@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/layoutsStyle.css')}}">
@endsection

@section('title', 'Masajistas')

@section('body')
    <livewire:masseuses-all  
    :masseuses="$masseuses" />
@endsection

@section('js')
    <script src="{{asset('js/layouts.js')}}"></script>
@endsection