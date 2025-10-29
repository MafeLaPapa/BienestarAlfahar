@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/layoutsStyle.css')}}">
@endsection

@section('title', 'Informacion del usuario')

@section('body')
    <livewire:users-show 
    :user="$user" />
@endsection

@section('js')
    <script src="{{asset('js/layouts.js')}}"></script>
@endsection