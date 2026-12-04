@extends('welcome')
@section('title', 'Регистрация')

@section('content')
    <div class="card card-center">
        <h1>Регистрация</h1>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $e)
                    <div>{{ $e }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <label for="login">Логин (латиница и цифры, мин. 6)</label>
            <input type="text" id="login" name="login" value="{{ old('login') }}" required>
            <label for="password">Пароль (мин. 8 символов)</label>
            <input type="password" id="password" name="password" required>
            <label for="full_name">ФИО</label>
            <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" required>
            <label for="phone">Контактный номер телефона</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required>
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            <button type="submit" class="btn">Зарегистрироваться</button>
        </form>
        <p class="small mt-2">
            Уже есть аккаунт? <a href="{{ route('login') }}" class="link">Войти</a>
        </p>
    </div>
@endsection
