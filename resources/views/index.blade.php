@extends('layouts.app')

@section('content')
    <div class="container d-flex align-items-center justify-content-center" style="height: 80vh;">
        <div class="d-flex flex-column align-items-center gap-2">
            @auth()
                <h1>Добро пожаловать, <span class="bg-warning text-dark">{{ auth()->user()->name }}!</span></h1>
                <a href="{{ route('links.index') }}" class="btn btn-warning">Перейти к ссылкам</a>
            @endauth

            @guest()
                    <h1>Url/Shortener</h1>
                    <p>Сервис для создания коротких ссылок</p>
                    <a href="{{ route('login') }}" class="btn btn-warning">Начать работу</a>
            @endguest
        </div>
    </div>
@endsection
