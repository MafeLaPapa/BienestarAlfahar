@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/layoutsStyle.css')}}">
@endsection

@section('title', 'Agendar cita')

@section('body')

    @if (session()->has('message'))
    <div class="success">
        {{session('message')}}
    </div>
    @endif
    
    @if (session()->has('error'))
    <div class="error__message">
        {{session('error')}}
    </div>
    @endif

    <livewire:dates-new 
    :masseuses="$masseuses"
    :massages="$massages"/>
@endsection

@section('js')
    <script src="{{ asset('js/newDate.js') }}"></script>
@endsection