@extends('layouts.app')

@section('title', 'Добро пожаловать')

@section('content')
    <div class="p-5 mb-4 bg-body-tertiary rounded-3">
        <div class="container-fluid py-4">
            <h1 class="display-5 fw-semibold">Добро пожаловать в ZZZ Tracker</h1>
            <p class="col-md-8 fs-5 text-body-secondary">
                Приложение для ведения учета собранных ресурсов для улучшения героев
            </p>
            <a class="btn btn-primary btn-lg" href="{{ route('heroes.index') }}">Открыть список героев</a>
        </div>
    </div>
@endsection
