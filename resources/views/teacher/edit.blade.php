@extends('admin.layouts.app')

@section('title', 'Редактировать учителя')

@section('content')

    <div class="card-box fade-up">

        <div class="card-box-header">
            <h6>
                <i class="bi bi-pencil-square me-2" style="color:var(--brown)"></i>
                Редактировать учителя
            </h6>

            <a href="{{ route('teachers.index') }}" class="btn-brown">
                <i class="bi bi-arrow-left"></i> Назад
            </a>
        </div>

        <form action="{{ route('teachers.update', $teacher) }}" method="POST" class="p-3">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Школа</label>
                    <select name="school_id" class="form-control" required>
                        <option value="" disabled>Выберите школу</option>
                        @foreach($schools as $school)
                            <option value="{{ $school->id }}"
                                {{ $teacher->school_id == $school->id ? 'selected' : '' }}>
                                {{ $school->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Предмет</label>
                    <select name="subject_id" class="form-control" required>
                        <option value="" disabled>Выберите предмет</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}"
                                {{ $teacher->subject_id == $subject->id ? 'selected' : '' }}>
                                {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Имя</label>
                    <input type="text" name="first_name" class="form-control"
                           value="{{ $teacher->first_name }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Фамилия</label>
                    <input type="text" name="last_name" class="form-control"
                           value="{{ $teacher->last_name }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Телефон</label>

                    <div class="input-group">
                        <span class="input-group-text">+992</span>
                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            id="phone"
                            value="{{ preg_replace('/^\+992/', '', $teacher->phone) }}"
                        >
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Опыт</label>
                    <input type="text" name="experience" class="form-control"
                           value="{{ $teacher->experience }}">
                </div>

            </div>

            <div class="mt-4 d-flex justify-content-between">
                <a href="{{ route('teachers.index') }}" class="btn-brown">
                    Назад
                </a>

                <button type="submit" class="btn-brown">
                    <i class="bi bi-check-lg"></i> Обновить
                </button>
            </div>

        </form>

    </div>

    <script>
        document.getElementById('phone').addEventListener('input', function (e) {
            let x = e.target.value.replace(/\D/g, '').substring(0,9);

            let formatted = '';

            if (x.length > 0) formatted += x.substring(0,2);
            if (x.length >= 3) formatted += ' ' + x.substring(2,5);
            if (x.length >= 6) formatted += ' ' + x.substring(5,7);
            if (x.length >= 8) formatted += ' ' + x.substring(7,9);

            e.target.value = formatted;
        });
    </script>

@endsection
