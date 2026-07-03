@extends('layouts.app')

@section('content')
    <div class="container" style="margin-top: 80px;">
        <h1>Вход</h1>
        <form action="{{ route('auth') }}" method="post">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="text" name="email" class="form-control" id="email" value="{{ old('email') }}">
                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Пароль</label>
                <input type="password" name="password" class="form-control" id="password">
                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <button type="submit" class="btn btn-warning">Войти</button>
            <div class="d-flex gap-2 mt-5">
                <p>Нет аккаунта?</p>
                <a href="{{ route('registration') }}">Регистрация</a>
            </div>
        </form>
    </div>
@endsection
