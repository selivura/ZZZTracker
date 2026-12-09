@extends('layouts.app')

@section('title', 'Редактировать героя')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h2 mb-4">Редактирование героя</h1>
                    @include('heroes._form', [
                        'hero' => $hero,
                        'formAction' => route('heroes.update', $hero),
                        'submitLabel' => 'Сохранить изменения',
                    ])
                </div>
            </div>
        </div>
    </div>
@endsection
