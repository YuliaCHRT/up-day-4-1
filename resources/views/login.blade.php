@extends('welcome')
@section('title', 'Вход')

@section('content')
    <div class="card card-center">
        <h1>Вход</h1>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $e)
                    <div>{{ $e }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <label for="login">Логин</label>
            <input type="text" id="login" name="login" value="{{ old('login') }}" required>

            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" class="btn">Войти</button>
        </form>

        <p class="small mt-2">
            Ещё не зарегистрированы? <a href="{{ route('register') }}" class="link">Регистрация</a>
        </p>
    </div>
@endsection
