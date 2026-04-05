@extends('admin.layouts.app')

@section('content')
    <div class="container mt-4">

        <h2 class="mb-4">✏️ Редактировать оценку</h2>

        <div class="card shadow">
            <div class="card-body">

                <form action="{{ route('grads.update', $grad->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">

                        <!-- STUDENT -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Ученик</label>
                            <select name="student_id" class="form-select" required>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}"
                                        {{ $grad->student_id == $student->id ? 'selected' : '' }}>
                                        {{ $student->last_name }}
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
                                        {{ $grad->subject_id == $subject->id ? 'selected' : '' }}>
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
                                        {{ $grad->teacher_id == $teacher->id ? 'selected' : '' }}>
                                        {{ $teacher->first_name }} {{ $teacher->last_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- GRADE -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Оценка</label>
                            <input type="text"
                                   name="grade"
                                   value="{{ $grad->grade }}"
                                   class="form-control">
                        </div>

                        <!-- DATE -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Дата</label>
                            <input type="date"
                                   name="date"
                                   value="{{ $grad->date }}"
                                   class="form-control">
                        </div>

                        <!-- COMMENT -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Комментарий</label>
                            <input type="text"
                                   name="comment"
                                   value="{{ $grad->comment }}"
                                   class="form-control">
                        </div>

                    </div>

                    <div class="mt-3">
                        <button class="btn btn-warning">
                            💾 Обновить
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
