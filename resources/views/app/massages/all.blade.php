@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/layoutsStyle.css')}}">
@endsection

@section('title', 'Másajes')

@section('body')
    <livewire:massages-all 
    :massages="$massages"/>
@endsection

@section('js')
    <script src="{{asset('js/layouts.js')}}"></script>
@endsection
