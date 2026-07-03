@extends('layouts.app')

@section('content')
    <div class="container" style="margin-top: 80px;">
        <h1>Создание короткой ссылки</h1>
        <form action="{{ route('links.store') }}" method="post">
            @csrf
            <div class="mb-3">
                <label for="url" class="form-label">Ссылка</label>
                <input type="text" name="url" placeholder="https://yourlink.com" class="form-control" id="url" value="{{ old('url') }}">
                @error('url') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="d-flex align-items-center gap-3">
                <button type="submit" class="btn btn-warning">Создать</button>
                <a href="{{ route('links.index') }}">← Назад</a>
            </div>
        </form>
    </div>
@endsection
