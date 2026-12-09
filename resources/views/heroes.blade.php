@extends('layouts.app')

@section('title', 'Список героев')

@section('content')
    @php
        $rarityLabels = [3 => 'S', 2 => 'A', 1 => 'B'];
        $elementLabels = [0 => 'Физический', 1 => 'Остриё', 2 => 'Огонь', 3 => 'Лёд', 4 => 'Мороз', 5 => 'Электричество', 6 => 'Эфир', 7 => 'Аура-тушь', 8 => 'Ветер', 9 => 'Люмифлюкс'];
        $specialtyLabels = [0 => 'Атака', 1 => 'Оглушение', 2 => 'Аномалия', 3 => 'Поддержка', 4 => 'Защита', 5 => 'Разрушение', 6 => 'Оружейник'];
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Список героев</h1>
            <p class="text-body-secondary mb-0">Информация о героях и ресурсах необходимых для прокачки.</p>
        </div>
        @can('create-hero')
            <a class="btn btn-primary" href="{{ route('heroes.create') }}">Добавить героя</a>
        @endcan
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            @if ($heroes->isEmpty())
                <p class="text-body-secondary mb-0">Записей пока нет.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Имя</th>
                            <th scope="col">Редкость</th>
                            <th scope="col">Элемент</th>
                            <th scope="col">Специальность</th>
                            <th scope="col">Ресурс A</th>
                            <th scope="col">Ресурс S</th>
                            @can('modify-hero')
                                <th scope="col" class="text-end">Действия</th>
                            @endcan
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($heroes as $hero)
                            <tr>
                                <td>{{ $hero->id }}</td>
                                <td class="fw-semibold">{{ $hero->name }}</td>
                                <td>{{ $rarityLabels[$hero->rarity] ?? $hero->rarity }}</td>
                                <td>{{ $elementLabels[$hero->element] ?? $hero->element }}</td>
                                <td>{{ $specialtyLabels[$hero->specialty] ?? $hero->specialty }}</td>
                                <td>{{ $hero->coreSkillResourceA?->name }}</td>
                                <td>{{ $hero->coreSkillResourceS?->name }}</td>
                                @can('modify-hero')
                                    <td>
                                        <div class="d-flex justify-content-end gap-2">
                                            <a class="btn btn-sm btn-outline-primary"
                                               href="{{ route('heroes.edit', $hero) }}">Редактировать</a>
                                            @can('destroy-hero')
                                                <form method="POST" action="{{ route('heroes.destroy', $hero) }}"
                                                      onsubmit="return confirm('Удалить этого героя?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger" type="submit">Удалить</button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                @endcan
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="mt-3">
        {{ $heroes->links() }}
    </div>
@endsection
