@extends('layouts.app')

@section('title', $title)

@section('content')
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h2">{{ $title }}</h1>
            <a class="btn btn-primary" href="{{ route('heroes.index') }}">К списку героев</a>
        </div>
    </div>
@endsection
