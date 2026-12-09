@extends('layouts.app')

@section('title', 'Профиль пользователя')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h2 mb-4">
                {{ $user ? 'Ресурсы пользователя '.$user->name : 'Пользователь не найден' }}
            </h1>

            @if ($user)
                @if ($user->resources->isEmpty())
                    <p class="text-body-secondary mb-0">У пользователя пока нет ресурсов.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Название</th>
                                <th scope="col">Количество</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($user->resources as $resource)
                                <tr>
                                    <td>{{ $resource->id }}</td>
                                    <td>{{ $resource->name }}</td>
                                    <td>{{ $resource->quantity }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
