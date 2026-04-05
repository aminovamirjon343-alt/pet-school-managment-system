@extends('admin.layouts.app')

@section('content')
    <div class="container mt-4">

        <h2 class="mb-4">✏️ Редактировать расписание</h2>

        <div class="card shadow">
            <div class="card-body">

                <form action="{{ route('schedules.update', $schedule->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">

                        <!-- CLASS -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Класс</label>
                            <select name="class_id" class="form-select" required>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}"
                                        {{ $schedule->class_id == $class->id ? 'selected' : '' }}>
                                        {{ $class->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- SUBJECT -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Предмет</label>
                            <select name="subject_id" class="form-select" required>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}"
                                        {{ $schedule->subject_id == $subject->id ? 'selected' : '' }}>
                                        {{ $subject->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- TEACHER -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Учитель</label>
                            <select name="teacher_id" class="form-select" required>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}"
                                        {{ $schedule->teacher_id == $teacher->id ? 'selected' : '' }}>
                                        {{ $teacher->first_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- DAY -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">День недели</label>
                            <select name="day_of_week" class="form-select" required>
                                @foreach(['Понедельник','Вторник','Среда','Четверг','Пятница','Суббота'] as $day)
                                    <option value="{{ $day }}"
                                        {{ $schedule->day_of_week == $day ? 'selected' : '' }}>
                                        {{ $day }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- LESSON -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Номер урока</label>
                            <input type="number"
                                   name="lesson_number"
                                   value="{{ $schedule->lesson_number }}"
                                   class="form-control"
                                   required>
                        </div>

                        <!-- TIME -->
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Начало</label>
                            <input type="time"
                                   name="start_time"
                                   value="{{ $schedule->start_time }}"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label class="form-label">Конец</label>
                            <input type="time"
                                   name="end_time"
                                   value="{{ $schedule->end_time }}"
                                   class="form-control"
                                   required>
                        </div>

                    </div>

                    <button class="btn btn-warning">💾 Обновить</button>
                    <a href="{{ route('schedules.index') }}" class="btn btn-secondary">⬅ Назад</a>

                </form>

            </div>
        </div>

    </div>

@endsection
