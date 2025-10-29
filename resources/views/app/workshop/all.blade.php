@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/layoutsStyle.css')}}">
@endsection

@section('title', 'Yoga')

@section('body')
    <livewire:workshops-all 
    :workshops="$workshops" />
@endsection

@section('js')
    <script src="{{asset('js/layouts.js')}}"></script>
@endsection