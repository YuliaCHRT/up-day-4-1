<?php
@extends('welcome')
@section('title', 'Панель администратора')

@section('content')
    <h1>Панель администратора</h1>
    <p class="small">Всего заявок: {{ $applications->count() }}</p>

    <div class="card">
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Пользователь</th>
                <th>Курс</th>
                <th>Дата начала</th>
                <th>Оплата</th>
                <th>Статус</th>
            </tr>
            </thead>
            <tbody>
            @forelse($applications as $a)
                <tr>
                    <td>{{ $a->id }}</td>
                    <td>
                        <strong>{{ $a->user->full_name }}</strong><br>
                        <span class="small">{{ $a->user->email }}</span><br>
                        <span class="small">{{ $a->user->phone }}</span>
                    </td>
                    <td>{{ $a->course->title }}</td>
                    <td>{{ date('d.m.Y', strtotime($a->start_date)) }}</td>
                    <td>{{ $a->payment_method }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.update.status', $a->id) }}">
                            @csrf
                            @method('PATCH')
                            <select name="status" onchange="this.form.submit()">
                                <option value="new"         {{ $a->status == 'new'         ? 'selected' : '' }}>Новая</option>
                                <option value="in_progress" {{ $a->status == 'in_progress' ? 'selected' : '' }}>Идёт обучение</option>
                                <option value="completed"   {{ $a->status == 'completed'   ? 'selected' : '' }}>Обучение завершено</option>
                            </select>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">Заявок пока нет</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
