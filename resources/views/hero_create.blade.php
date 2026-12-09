@extends('layouts.app')

@section('title', 'Добавить героя')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h2 mb-4">Добавление героя</h1>
                    @include('heroes._form', [
                        'hero' => null,
                        'formAction' => route('heroes.store'),
                        'submitLabel' => 'Добавить героя',
                    ])
                </div>
            </div>
        </div>
    </div>
@endsection
