@extends('admin.layouts.app')

@section('title', 'Информация о студенте')

@section('content')

    <div class="card-box fade-up">

        <div class="card-box-header">
            <h6>
                <i class="bi bi-person me-2" style="color:var(--brown)"></i>
                Информация о студенте
            </h6>
        </div>

        <div class="p-3">

            <div class="row g-3">

                <div class="col-md-6">
                    <strong>ID:</strong>
                    <div>{{ $student->id }}</div>
                </div>

                <div class="col-md-6">
                    <strong>Пользователь:</strong>
                    <div>{{ $student->user->name ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <strong>Имя:</strong>
                    <div>{{ $student->first_name }}</div>
                </div>

                <div class="col-md-6">
                    <strong>Фамилия:</strong>
                    <div>{{ $student->last_name }}</div>
                </div>

                <div class="col-md-6">
                    <strong>Дата рождения:</strong>
                    <div>{{ $student->birth_date }}</div>
                </div>

                <div class="col-md-6">
                    <strong>Пол:</strong>
                    <div>{{ $student->gender }}</div>
                </div>

                <div class="col-md-6">
                    <strong>Школа:</strong>
                    <div>{{ $student->school->name ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <strong>Класс:</strong>
                    <div>{{ $student->class->name ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <strong>Адрес:</strong>
                    <div>{{ $student->address }}</div>
                </div>

                <div class="col-md-6">
                    <strong>Телефон:</strong>
                    <div>+992 {{ $student->phone }}</div>
                </div>

                <div class="col-md-6">
                    <strong>Создано:</strong>
                    <div>{{ $student->created_at?->format('d.m.Y H:i') }}</div>
                </div>

                <div class="col-md-6">
                    <strong>Обновлено:</strong>
                    <div>{{ $student->updated_at?->format('d.m.Y H:i') }}</div>
                </div>

            </div>


            <div class="mt-4 d-flex justify-content-between">

                <a href="{{ route('students.index') }}" class="btn btn-secondary">
                    ← Назад
                </a>

                <a href="{{ route('students.edit', $student->id) }}" class="btn-brown">
                    ✏️ Редактировать
                </a>

            </div>

        </div>

    </div>

@endsection
