@extends('admin.layouts.app')

@section('content')

    <div class="container py-4">

        <div class="card shadow-sm border-0 rounded-4">

            <div class="card-header bg-white border-0">
                <h5 class="mb-0 fw-semibold">✏️ Редактировать класс</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('classes.update', $class->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Школа --}}
                    <div class="mb-3">
                        <label class="form-label">Школа</label>
                        <select name="school_id" class="form-select rounded-3" required>
                            <option value="">-- Выберите школу --</option>
                            @foreach($schools as $school)
                                <option value="{{ $school->id }}"
                                    {{ old('school_id', $class->school_id) == $school->id ? 'selected' : '' }}>
                                    {{ $school->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Название класса --}}
                    <div class="mb-3">
                        <label class="form-label">Название класса</label>
                        <input type="text"
                               name="name"
                               class="form-control rounded-3"
                               value="{{ old('name', $class->name) }}"
                               required>
                    </div>

                    {{-- Учитель --}}
                    <div class="mb-3">
                        <label class="form-label">Учитель</label>
                        <select name="teacher_id" class="form-select rounded-3" required>
                            <option value="">-- Выберите учителя --</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}"
                                    {{ old('teacher_id', $class->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->first_name }} {{ $teacher->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Год --}}
                    <div class="mb-3">
                        <label class="form-label">Год</label>
                        <input type="number"
                               name="year"
                               class="form-control rounded-3"
                               value="{{ old('year', $class->year) }}"
                               required>
                    </div>

                    {{-- Кнопки --}}
                    <div class="d-flex justify-content-between mt-4">

                        <a href="{{ route('classes.index') }}"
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
