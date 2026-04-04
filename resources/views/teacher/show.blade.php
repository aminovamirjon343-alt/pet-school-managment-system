@extends('admin.layouts.app')

@section('title', 'Информация об учителе')

@section('content')

    <div class="card-box fade-up">

        <div class="card-box-header">
            <h6>
                <i class="bi bi-person me-2" style="color:var(--brown)"></i>
                {{ $teacher->first_name }} {{ $teacher->last_name }}
            </h6>

            <a href="{{ route('teachers.index') }}" class="btn-brown">
                <i class="bi bi-arrow-left"></i> Назад
            </a>
        </div>

        <div class="p-3">

            <div class="row g-3">

                <div class="col-md-6">
                    <div class="info-box">
                        <span>ID</span>
                        <strong>{{ $teacher->id }}</strong>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <span>Школа</span>
                        <strong>{{ $teacher->school->name ?? '-' }}</strong>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <span>Имя</span>
                        <strong>{{ $teacher->first_name }}</strong>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <span>Фамилия</span>
                        <strong>{{ $teacher->last_name }}</strong>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <span>Предмет</span>
                        <strong>{{ $teacher->subject->name ?? '-' }}</strong>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <span>Телефон</span>
                        <strong>{{ $teacher->phone }}</strong>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <span>Опыт</span>
                        <strong>{{ $teacher->experience }}</strong>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <span>Создано</span>
                        <strong>{{ $teacher->created_at?->format('d.m.Y H:i') }}</strong>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <span>Обновлено</span>
                        <strong>{{ $teacher->updated_at?->format('d.m.Y H:i') }}</strong>
                    </div>
                </div>

            </div>

            <div class="mt-4 d-flex justify-content-end gap-2">
                <a href="{{ route('teachers.edit', $teacher) }}" class="btn-brown">
                    <i class="bi bi-pencil"></i> Изменить
                </a>
            </div>

        </div>

    </div>

@endsection
