@php use Illuminate\Support\Str; @endphp
@extends('layouts.app')

@section('content')
    <div class="container" style="margin-top: 80px;">
        <div class="d-flex align-items-center gap-3">
            <h1>Мои ссылки</h1>
            <a href="{{ route('links.create') }}" class="btn btn-warning">+ Добавить ссылку</a>
        </div>

        <p class="mt-2">Общее кол-во переходов: <span class="fw-bold">{{ $totalClicks }}</span></p>

        <table class="table mt-2">
            <thead>
            <tr>
                <th scope="col">Ссылка</th>
                <th scope="col">Короткая ссылка</th>
                <th scope="col">Кол-во переходов</th>
                <th scope="col">Действия</th>
            </tr>
            </thead>
            <tbody>
            @foreach($links as $link)
                <tr>
                    <td><a href="{{ $link->url }}" target="_blank">{{ Str::limit($link->url, 50) }}</a></td>
                    <td><a href="{{ url($link->code) }}" target="_blank">{{ url($link->code) }}</a></td>
                    <td>{{ $link->statistics_count }}</td>
                    <td class="d-flex align-items-center gap-2">
                        <a href="{{ route('links.show', $link) }}" class="btn btn-warning">Статистика</a>

                        <form action="{{ route('links.destroy', $link) }}" method="post" onsubmit="return confirm('Вы уверены, что хотите удалить ссылку?')">
                            @method('DELETE')
                            @csrf
                            <button type="submit" class="btn btn-danger">Удалить</button>
                        </form>
                    </td>
                </tr>
            @endforeach

            </tbody>
        </table>

        <div class="mt-2">
            {{ $links->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
