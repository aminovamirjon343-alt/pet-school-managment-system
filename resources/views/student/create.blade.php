@extends('admin.layouts.app')

@section('title', 'Добавить студента')

@section('content')

    <div class="card-box fade-up">

        <div class="card-box-header">
            <h6>
                <i class="bi bi-person-plus me-2" style="color:var(--brown)"></i>
                Добавить студента
            </h6>
        </div>

        <form action="{{ route('students.store') }}" method="POST" class="p-3">
            @csrf

            <div class="row g-3">

                <!-- User -->
                <div class="col-md-6">
                    <label class="form-label">Пользователь</label>
                    <select name="user_id" class="form-control">
                        <option value="">Выберите</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- School -->
                <div class="col-md-6">
                    <label class="form-label">Школа</label>
                    <select name="school_id" class="form-control">
                        @foreach($schools as $school)
                            <option value="{{ $school->id }}">{{ $school->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Фамилия</label>
                    <input type="text" name="last_name" class="form-control">
                </div>
                <!-- Class -->


                <!-- Name -->
                <div class="col-md-6">
                    <label class="form-label">Имя</label>
                    <input type="text" name="first_name" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Класс</label>
                    <select name="class_id" class="form-control">
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Birth -->
                <div class="col-md-6">
                    <label class="form-label">Дата рождения</label>
                    <input type="date" name="birth_date" class="form-control">
                </div>

                <!-- Gender -->
                <div class="col-md-6">
                    <label class="form-label">Пол</label>
                    <input type="text" name="gender" class="form-control">
                </div>

                <!-- Address -->
                <div class="col-md-6">
                    <label class="form-label">Адрес</label>
                    <input type="text" name="address" class="form-control">
                </div>

                <!-- Phone -->
                <div class="col-md-6">
                    <label class="form-label">Телефон</label>

                    <div class="input-group">
                        <span class="input-group-text">+992</span>
                        <input type="text" name="phone"
                               value="{{ $student->phone ?? '' }}"
                               class="form-control" id="phone">
                    </div>
                </div>


            </div>

            <!-- Button -->
            <div class="mt-4 d-flex justify-content-end">
                <button type="submit" class="btn-brown">
                    <i class="bi bi-check-lg"></i> Сохранить
                </button>
            </div>

        </form>

    </div>


@endsection
