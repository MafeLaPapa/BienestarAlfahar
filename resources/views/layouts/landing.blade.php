<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @livewireStyles
    @yield('css')
    <title>@yield('title')</title>
</head>
<body>
    <div class="container__grid">
        @include('layouts._partials.style')
        @include('layouts._partials.header')
        @if (auth()->check())
            @if (auth()->user()->role == 'Jefe')
                @include('layouts._partials.nav')
            @elseif (auth()->user()->role == 'Administrador')
                @include('layouts._partials.navAdmin')
            @endif
        @endif
        @if (!auth()->check())
            <div class="container__white2">
                @yield('body')
            </div>
        @else
            <div class="container__white">
                <div class="container__gray">
                    @yield('body')
                </div>
            </div>
        @endif
    </div>
    @livewireScripts
    @yield('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @stack('scripts')
</body>
</html>