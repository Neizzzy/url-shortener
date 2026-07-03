@extends('layouts.app')

@section('content')
    <div class="container" style="margin-top: 80px;">
        <div class="d-flex align-items-center gap-3">
            <h1>Статистика ссылки</h1>
            <a href="{{ route('links.index') }}" >← Назад</a>
        </div>
        <table class="table mt-4">
            <thead>
            <tr>
                <th scope="col">Ip</th>
                <th scope="col">Дата перехода</th>
            </tr>
            </thead>
            <tbody>
                @foreach($statistics as $statistic)
                    <tr>
                        <td>{{ $statistic->ip }}</td>
                        <td>{{ $statistic->created_at->format("d-m-y H:i") }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-2">
            {{ $statistics->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
