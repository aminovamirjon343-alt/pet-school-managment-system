@extends('admin.layouts.app')

@section('content')

    <div class="container py-4">

        <div class="card shadow-sm border-0 rounded-4">

            <div class="card-header bg-white border-0">
                <h5 class="mb-0 fw-semibold">✏️ Редактировать предмет</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Название --}}
                    <div class="mb-3">
                        <label class="form-label">Название</label>
                        <input type="text"
                               name="name"
                               class="form-control rounded-3"
                               value="{{ old('name', $subject->name) }}"
                               required>
                    </div>

                    {{-- Описание --}}
                    <div class="mb-3">
                        <label class="form-label">Описание</label>
                        <textarea name="description"
                                  class="form-control rounded-3"
                                  rows="3"
                                  required>{{ old('description', $subject->description) }}</textarea>
                    </div>

                    {{-- Кнопки --}}
                    <div class="d-flex justify-content-between">

                        <a href="{{ route('subjects.index') }}"
                           class="btn btn-outline-secondary">
                            ← Назад
                        </a>

                        <button type="submit" class="btn btn-brown px-4">
                            💾 Обновить
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

@endsection
