@extends('admin.layouts.app')

@section('content')

    <div class="container mt-4">

        <h2 class="mb-4">📊 Добавить оценку</h2>

        <div class="card shadow">
            <div class="card-body">

                <form action="{{ route('grads.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        <!-- STUDENT -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Ученик</label>
                            <select name="student_id" class="form-select" required>
                                <option value="">-- Выберите --</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}">
                                        {{ $student->last_name }}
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
                                        {{ $teacher->first_name }} {{ $teacher->last_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- GRADE -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Оценка</label>
                            <input type="text" name="grade" class="form-control" placeholder="Например: 5">
                        </div>

                        <!-- DATE -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Дата</label>
                            <input type="date" name="date" class="form-control">
                        </div>

                        <!-- COMMENT -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Комментарий</label>
                            <input type="text" name="comment" class="form-control" placeholder="Комментарий">
                        </div>

                    </div>

                    <div class="mt-3">
                        <button class="btn btn-success">
                            💾 Сохранить
                        </button>

                        <a href="{{ route('grads.index') }}" class="btn btn-secondary">
                            ⬅ Назад
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>

@endsection
