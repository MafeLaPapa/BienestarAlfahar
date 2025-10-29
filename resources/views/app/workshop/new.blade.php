@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/layoutsStyle.css')}}">
@endsection

@section('title', 'Agendar clase de yoga')

@section('body')
    @if (session()->has('message'))
    <div class="success">
        {{session('message')}}
    </div>
    @endif

    <livewire:workshops-new />
@endsection

@section('js')
    <script src="{{ asset('js/newDate.js') }}"></script>
@endsection