@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/layoutsStyle.css')}}">
@endsection

@section('title', 'Editar cita')

@section('body')

    @if (session()->has('message'))
    <div class="success">
        {{session('message')}}
    </div>
    @endif

    <livewire:dates-edit
    :date="$date"
    :massages="$massages"
    :masseuses="$masseuses" />
@endsection

@section('js')
    <script src="{{asset('js/layouts.js')}}"></script>
@endsection