@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/layoutsStyle.css')}}">
@endsection

@section('title', 'Usuarios')

@section('body')
    <livewire:users-all 
    :users="$users" />
@endsection

@section('js')
    <script src="{{asset('js/layouts.js')}}"></script>
@endsection