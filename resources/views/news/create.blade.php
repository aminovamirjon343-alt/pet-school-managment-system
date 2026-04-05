@extends('admin.layouts.app')

@section('content')
    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">📰 Добавить новость</h2>

            <a href="{{ route('news.index') }}" class="btn btn-outline-secondary">
                ⬅ Назад
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">

                <form action="{{ route('news.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">

                        <!-- SCHOOL -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Школа</label>
                            <select name="school_id" class="form-select" required>
                                <option value="">-- Выберите школу --</option>
                                @foreach($schools as $school)
                                    <option value="{{ $school->id }}">
                                        {{ $school->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- DATE -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Дата публикации</label>
                            <input type="date"
                                   name="published_at"
                                   class="form-control"
                                   value="{{ old('published_at') }}">
                        </div>

                        <!-- TITLE -->
                        <div class="col-12 mb-3">
                            <label class="form-label">Заголовок</label>
                            <input type="text"
                                   name="title"
                                   class="form-control"
                                   value="{{ old('title') }}"
                                   placeholder="Введите заголовок..."
                                   required>
                        </div>

                        <!-- CONTENT -->
                        <div class="col-12 mb-3">
                            <label class="form-label">Содержание</label>
                            <textarea name="content"
                                      class="form-control"
                                      rows="5"
                                      placeholder="Введите текст новости..."
                                      required>{{ old('content') }}</textarea>
                        </div>

                        <!-- IMAGE -->
                        <div class="col-12 mb-3">
                            <label class="form-label">Изображение</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                    </div>

                    <div class="mt-3">
                        <button class="btn btn-success">
                            💾 Сохранить
                        </button>

                        <a href="{{ route('news.index') }}" class="btn btn-outline-secondary">
                            Отмена
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>

@endsection
