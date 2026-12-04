<?php
@extends('welcome')
@section('title', 'Оформление заявки')

@section('content')
    <div class="card card-wide">
        <h1>Оформление заявки</h1>
        <p>Выберите курс, удобную дату начала и способ оплаты.</p>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $e)
                    <div>{{ $e }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('apply.store') }}">
            @csrf

            <label for="course_id">Курс</label>
            <select id="course_id" name="course_id" required>
                <option value="">выберите курс </option>
                @foreach($courses as $c)
                    <option value="{{ $c->id }}">{{ $c->title }}</option>
                @endforeach
            </select>

            <label for="start_date">Дата начала обучения</label>
            <input type="date" id="start_date" name="start_date" required>

            <label for="payment_method">Способ оплаты</label>
            <select id="payment_method" name="payment_method" required>
                <option value="">выберите способ</option>
                <option value="Банковская карта">Банковская карта</option>
                <option value="Счёт от юридического лица">Счёт от юридического лица</option>
                <option value="Наличные">Наличные</option>
            </select>

            <button type="submit" class="btn">Отправить заявку</button>
        </form>
    </div>
@endsection
