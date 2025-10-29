@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/layoutsStyle.css')}}">
@endsection

@section('title', 'Agenda')

@section('body')
    @if (session()->has('message'))
    <div class="success">
        {{session('message')}}
    </div>
    @endif
    
    <livewire:timetables-all 
    masseuses="$masseuses" />
@endsection

@section('js')
    <script src="{{asset('js/layouts.js')}}"></script>
@endsection