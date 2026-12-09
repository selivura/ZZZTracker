@extends('layouts.app')

@section('title', 'Ресурс')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h2 mb-4">
                {{ $resource ? 'Герои, использующие ресурс '.$resource->name : 'Ресурс не найден' }}
            </h1>

            @if ($resource)
                @if ($resource->heroesUsingResourceA->isEmpty())
                    <p class="text-body-secondary mb-0">Герои, использующие этот ресурс, не найдены.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Имя</th>
                                <th scope="col">Элемент</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($resource->heroesUsingResourceA as $hero)
                                <tr>
                                    <td>{{ $hero->id }}</td>
                                    <td>{{ $hero->name }}</td>
                                    <td>{{ $hero->element }}</td>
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
