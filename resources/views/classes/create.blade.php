@extends('admin.layouts.app')

@section('content')

    <div class="container py-4">

        <div class="card shadow-sm border-0 rounded-4">

            <div class="card-header bg-white border-0">
                <h5 class="mb-0 fw-semibold">🏫 Добавить класс</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('classes.store') }}" method="POST">
                    @csrf

                    {{-- Школа --}}
                    <div class="mb-3">
                        <label class="form-label">Школа</label>
                        <select name="school_id"
                                class="form-select rounded-3 @error('school_id') is-invalid @enderror"
                                required>
                            <option value="">-- Выберите школу --</option>
                            @foreach($schools as $school)
                                <option value="{{ $school->id }}"
                                    {{ old('school_id') == $school->id ? 'selected' : '' }}>
                                    {{ $school->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('school_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Название класса --}}
                    <div class="mb-3">
                        <label class="form-label">Название класса</label>
                        <input type="text"
                               name="name"
                               class="form-control rounded-3 @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="Например: 8-А"
                               required>

                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Учитель --}}
                    <div class="mb-3">
                        <label class="form-label">Учитель</label>
                        <select name="teacher_id"
                                class="form-select rounded-3 @error('teacher_id') is-invalid @enderror"
                                required>
                            <option value="">-- Выберите учителя --</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}"
                                    {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->first_name }} {{ $teacher->last_name }}
                                </option>
                            @endforeach
                        </select>

                        @error('teacher_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Год --}}
                    <div class="mb-3">
                        <label class="form-label">Год</label>
                        <input type="number"
                               name="year"
                               class="form-control rounded-3 @error('year') is-invalid @enderror"
                               value="{{ old('year') }}"
                               placeholder="2024"
                               required>

                        @error('year')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Кнопки --}}
                    <div class="d-flex justify-content-between mt-4">

                        <a href="{{ route('classes.index') }}"
                           class="btn btn-outline-secondary">
                            ← Назад
                        </a>

                        <button type="submit"
                                class="btn btn-brown px-4"
                                onclick="return confirm('Создать класс?')">
                            💾 Сохранить
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
