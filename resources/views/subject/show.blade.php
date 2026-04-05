@extends('admin.layouts.app')

@section('content')

    <div class="container py-4">

        <div class="card shadow border-0 rounded-4">

            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">📘 Предмет</h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <small class="text-muted">ID</small>
                    <div class="fw-semibold">{{ $subject->id }}</div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Название</small>
                    <div class="fw-semibold fs-5">{{ $subject->name }}</div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Описание</small>
                    <div class="text-secondary">
                        {{ $subject->description ?: '— нет описания —' }}
                    </div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Создано</small>
                    <div>
                        {{ $subject->created_at ? $subject->created_at->format('d.m.Y H:i') : '-' }}
                    </div>
                </div>

                <div class="mb-4">
                    <small class="text-muted">Обновлено</small>
                    <div>
                        {{ $subject->updated_at ? $subject->updated_at->format('d.m.Y H:i') : '-' }}
                    </div>
                </div>

                <div class="d-flex justify-content-between">

                    <a href="{{ route('subjects.index') }}" class="btn btn-outline-secondary">
                        ← Назад
                    </a>

                    <a href="{{ route('subjects.edit', $subject->id) }}" class="btn btn-dark">
                        ✏️ Редактировать
                    </a>

                </div>

            </div>

        </div>

    </div>

@endsection
