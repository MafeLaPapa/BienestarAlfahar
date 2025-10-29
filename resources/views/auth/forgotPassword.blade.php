@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/homeStyle.css') }}">
@endsection

@section('title', 'Olvidé mi contraseña')

@section('body')
<div class="container__forgot">
    <div class="title">
        <h2>Olvide mi contraseña</h2>
    </div>
    <div class="form__forgot">
        <form class="form" action="{{ route('password.email') }}" method="POST">
            @csrf
            <label for="email" class="login__label">
                <p>Correo</p>
                <input type="email" name="email" value="{{ old('email') }}" class="login__input">
                @error('email')
                <p><livewire:alerts :message="$message" /></p>
                @enderror
            </label>
            <div class="container__btn__send">
                <button type="submit">Enviar enlace</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('js')
    <script src="{{ asset('js/layouts.js') }}"></script>
@endsection

{{-- @if (session()->has('message'))
<div class="success">
    {{session('message')}}
</div>
@endif --}}


