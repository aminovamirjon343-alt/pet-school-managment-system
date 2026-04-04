@extends('admin.layouts.app')

@section('title', 'Редактировать студента')

@section('content')

    <div class="card-box fade-up">

        <div class="card-box-header">
            <h6>
                <i class="bi bi-pencil-square me-2" style="color:var(--brown)"></i>
                Редактировать студента
            </h6>
        </div>

        <form action="{{ route('students.update', $student->id) }}" method="POST" class="p-3">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <!-- User -->
                <div class="col-md-6">
                    <label class="form-label">Пользователь</label>
                    <select name="user_id" class="form-control">
                        @foreach($users as $user)
                            <option value="{{ $user->id }}"
                                @selected($student->user_id == $user->id)>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- School -->
                <div class="col-md-6">
                    <label class="form-label">Школа</label>
                    <select name="school_id" class="form-control">
                        @foreach($schools as $school)
                            <option value="{{ $school->id }}"
                                @selected($student->school_id == $school->id)>
                                {{ $school->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Class -->
                <div class="col-md-6">
                    <label class="form-label">Класс</label>
                    <select name="class_id" class="form-control">
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}"
                                @selected($student->class_id == $class->id)>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Name -->
                <div class="col-md-6">
                    <label class="form-label">Имя</label>
                    <input type="text" name="first_name"
                           value="{{ $student->first_name }}"
                           class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Фамилия</label>
                    <input type="text" name="last_name"
                           value="{{ $student->last_name }}"
                           class="form-control">
                </div>

                <!-- Birth -->
                <div class="col-md-6">
                    <label class="form-label">Дата рождения</label>
                    <input type="date" name="birth_date"
                           value="{{ $student->birth_date }}"
                           class="form-control">
                </div>

                <!-- Gender -->
                <div class="col-md-6">
                    <label class="form-label">Пол</label>
                    <input type="text" name="gender"
                           value="{{ $student->gender }}"
                           class="form-control">
                </div>

                <!-- Address -->
                <div class="col-md-6">
                    <label class="form-label">Адрес</label>
                    <input type="text" name="address"
                           value="{{ $student->address }}"
                           class="form-control">
                </div>

                <!-- Phone -->
                <div class="col-md-6">
                    <label class="form-label">Телефон</label>

                    <div class="input-group">
                        <span class="input-group-text">+992</span>
                        <input type="text" name="phone"
                               value="{{ $student->phone }}"
                               class="form-control" id="phone">
                    </div>
                </div>

            </div>

            <!-- Button -->
            <div class="mt-4 d-flex justify-content-end">
                <button type="submit" class="btn-brown">
                    <i class="bi bi-check-lg"></i> Обновить
                </button>
            </div>

        </form>

    </div>



@endsection
