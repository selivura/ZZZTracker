@extends('layouts.app')

@section('title', 'Вход')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h2 mb-4">Вход в систему</h1>
                    <form method="POST" action="{{ route('authenticate') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="email">Электронная почта</label>
                            <input class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                                   type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="password">Пароль</label>
                            <input class="form-control @error('password') is-invalid @enderror" id="password"
                                   name="password" type="password" autocomplete="current-password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button class="btn btn-primary w-100" type="submit">Войти</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
