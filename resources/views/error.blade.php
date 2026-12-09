@extends('layouts.app')

@section('title', 'Сообщение')

@section('content')
    <div class="card">
        <div class="card-body">
            <h1 class="h3">{{ $message }}</h1>
            <a class="btn btn-outline-primary mt-3" href="{{ route('heroes.index') }}">К списку героев</a>
        </div>
    </div>
@endsection
