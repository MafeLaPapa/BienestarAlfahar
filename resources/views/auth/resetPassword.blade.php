@extends('layouts.landing')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/homeStyle.css') }}">
@endsection

@section('title', 'Restablecer contraseña')

@section('body')
<div class="container__forgot">
    <div class="title">
        <h2>Restablecer contraseña</h2>
    </div>
    <div class="form__reset">
        <form class="form" action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
            <label for="email" class="login__label">
                <p>Correo</p>
                <input type="email" name="email" value="{{ old('email') }}" class="login__input">
                @error('email')
                    <div class="error__none">
                        <p>{{ $message }}</p>
                    </div>
                @enderror
            </label>
            <label for="password" class="login__label">
                <p>Contraseña</p>
                <input type="password" name="password" class="login__input">
                @error('password')
                    <div class="error__none">
                        <p>{{ $message }}</p>
                    </div>
                @enderror
            </label>
            <label for="password_confirmation" class="login__label">
                <p>Confirmar contraseña</p>
                <input type="password" name="password_confirmation" class="login__input">
            </label>
            <div class="container__btn__send">
                <button type="submit">Restablecer contraseña</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('js')
    <script src="{{ asset('js/layouts.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            setTimeout(function() {
                $('.error__message').fadeOut('slow');
            }, 2000);
        });
    </script>
@endsection
