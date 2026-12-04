<?php
@extends('welcome')
@section('title', 'Личный кабинет')

@section('content')
    <h1>Личный кабинет</h1>
    <p>Добро пожаловать, <strong>{{ auth()->user()->full_name }}</strong>!</p>

    <div class="card">
        <h2>Мои заявки</h2>
        <a href="{{ route('apply.create') }}" class="btn mb-2">Оформить новую заявку</a>

        <table>
            <thead>
            <tr>
                <th>Курс</th>
                <th>Дата начала</th>
                <th>Способ оплаты</th>
                <th>Статус</th>
            </tr>
            </thead>
            <tbody>
            @forelse($applications as $a)
                @php
                    $statuses = [
                        'new'         => 'Новая',
                        'in_progress' => 'Идёт обучение',
                        'completed'   => 'Обучение завершено',
                    ];
                @endphp
                <tr>
                    <td>{{ $a->course->title }}</td>
                    <td>{{ date('d.m.Y', strtotime($a->start_date)) }}</td>
                    <td>{{ $a->payment_method }}</td>
                    <td>{{ $statuses[$a->status] ?? $a->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Заявок пока нет</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2>Оставить отзыв</h2>
        <form method="POST" action="{{ route('review.store') }}">
            @csrf
            <textarea name="content" rows="3" placeholder="Поделитесь впечатлениями о курсе..." required></textarea>
            <button type="submit" class="btn">Отправить отзыв</button>
        </form>

        @if($reviews->count())
            <h3 class="mt-2">Мои отзывы</h3>
            @foreach($reviews as $r)
                <div class="review-item">
                    <p>{{ $r->content }}</p>
                    <p class="small">{{ date('d.m.Y в H:i', strtotime((string) $r->created_at)) }}</p>
                </div>
            @endforeach
        @endif
    </div>
@endsection
