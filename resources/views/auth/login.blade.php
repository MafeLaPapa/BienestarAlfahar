
@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/homeStyle.css')}}">
@endsection

@section('title', 'Inicio')

@section('body')
<div class="container__blue">
    <div class="container__login">
        <div class="grid__login">
            <div class="login">
                <div class="title__form">
                    <h2>Iniciar sesión</h2>
                </div>
                <form class="form__login" action="{{route('login')}}" method="POST" novalidate>
                    @csrf
                    <label for="email" class="login__label">
                        <p>Correo</p>
                        <input id="email" type="email" name="email" value="{{old('email')}}" class="login__input">
                        @error('email')
                        <p><livewire:alerts :message="$message" /></p>
                        @enderror
                    </label>
                    <label for="password" class="login__label">
                        <p>Contraseña</p>
                        <input id="password" type="password" name="password" class="login__input">
                        @error('password')
                        <p><livewire:alerts :message="$message" /></p>
                        @enderror
                    </label>
                    <div class="container__btn__send">
                        <button type="submit">Iniciar sesión</button>
                    </div>
                    <div class="forget__password">
                        <label class="remember" for="remember__checkbox">
                            <input type="checkbox" name="remember" class="remember__checkbox">Recuérdame
                        </label>
                        <a href="{{route('password.request')}}">¿Olvidaste tu contraseña?</a>
                    </div>
                </form>
            </div>
            <img class="img__login" src="{{asset('assets/img/hotel.jpg')}}" alt="Hotel Alfahar">
        </div>
    </div>
</div>
@endsection

@section('js')
    <script src="{{asset('js/layouts.js')}}"></script>
@endsection