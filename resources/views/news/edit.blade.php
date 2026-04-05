@extends('admin.layouts.app')

@section('content')
        <div class="container mt-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold">✏️ Редактировать новость</h2>

                <a href="{{ route('news.index') }}" class="btn btn-outline-secondary">
                    ⬅ Назад
                </a>
            </div>

            <!-- ERRORS -->
            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Ошибка!</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <form action="{{ route('news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">

                            <!-- SCHOOL -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Школа</label>
                                <select name="school_id" class="form-select" required>
                                    <option value="">-- Выберите школу --</option>
                                    @foreach($schools as $school)
                                        <option value="{{ $school->id }}"
                                            {{ old('school_id', $news->school_id) == $school->id ? 'selected' : '' }}>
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
                                       value="{{ old('published_at', optional($news->published_at)->format('Y-m-d')) }}">
                            </div>

                            <!-- TITLE -->
                            <div class="col-12 mb-3">
                                <label class="form-label">Заголовок</label>
                                <input type="text"
                                       name="title"
                                       class="form-control"
                                       value="{{ old('title', $news->title) }}"
                                       required>
                            </div>

                            <!-- CONTENT -->
                            <div class="col-12 mb-3">
                                <label class="form-label">Содержание</label>
                                <textarea name="content"
                                          class="form-control"
                                          rows="5"
                                          required>{{ old('content', $news->content) }}</textarea>
                            </div>

                            <!-- IMAGE -->
                            <div class="col-12 mb-3">
                                <label class="form-label">Изображение</label>
                                <input type="file" name="image" class="form-control">

                                @if($news->image)
                                    <div class="mt-3">
                                        <p class="small text-muted mb-1">Текущее изображение:</p>
                                        <img src="{{ asset('storage/' . $news->image) }}"
                                             width="150"
                                             class="rounded shadow-sm">
                                    </div>
                                @endif
                            </div>

                        </div>

                        <!-- BUTTONS -->
                        <div class="mt-3">
                            <button class="btn btn-warning">
                                💾 Обновить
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
