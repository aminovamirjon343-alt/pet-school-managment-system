@extends('admin.layouts.app')

@section('content')

    <div class="container mt-4">

        <h2 class="mb-4">➕ Добавить расписание</h2>

        <div class="card shadow">
            <div class="card-body">

                <form action="{{ route('schedules.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        <!-- CLASS -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Класс</label>
                            <select name="class_id" class="form-select" required>
                                <option value="">-- Выберите --</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">
                                        {{ $class->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- SUBJECT -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Предмет</label>
                            <select name="subject_id" class="form-select" required>
                                <option value="">-- Выберите --</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}">
                                        {{ $subject->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- TEACHER -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Учитель</label>
                            <select name="teacher_id" class="form-select" required>
                                <option value="">-- Выберите --</option>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}">
                                        {{ $teacher->first_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- DAY -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">День недели</label>
                            <select name="day_of_week" class="form-select" required>
                                <option value="">-- Выберите --</option>
                                <option>Понедельник</option>
                                <option>Вторник</option>
                                <option>Среда</option>
                                <option>Четверг</option>
                                <option>Пятница</option>
                                <option>Суббота</option>
                            </select>
                        </div>

                        <!-- LESSON NUMBER -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Номер урока</label>
                            <input type="number"
                                   name="lesson_number"
                                   class="form-control"
                                   required>
                        </div>

                        <!-- TIME -->
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Начало</label>
                            <input type="time"
                                   name="start_time"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label class="form-label">Конец</label>
                            <input type="time"
                                   name="end_time"
                                   class="form-control"
                                   required>
                        </div>

                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-success">
                            💾 Сохранить
                        </button>

                        <a href="{{ route('schedules.index') }}" class="btn btn-secondary">
                            ⬅ Назад
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>

@endsection
