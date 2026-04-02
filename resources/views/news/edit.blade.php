<h1>Редактировать новость</h1>

<a href="{{ route('news.index') }}" class="btn btn-secondary mb-3">
    Назад к списку
</a>

@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Школа</label>
        <select name="school_id" class="form-control" required>
            <option value="">-- Выберите школу --</option>
            @foreach($schools as $school)
                <option value="{{ $school->id }}"
                    {{ old('school_id', $news->school_id) == $school->id ? 'selected' : '' }}>
                    {{ $school->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Заголовок</label>
        <input
            type="text"
            name="title"
            class="form-control"
            value="{{ old('title', $news->title) }}"
            required
        >
    </div>

    <div class="mb-3">
        <label>Содержание</label>
        <textarea
            name="content"
            class="form-control"
            rows="5"
            required
        >{{ old('content', $news->content) }}</textarea>
    </div>

    <div class="mb-3">
        <label>Изображение</label>
        <input type="file" name="image" class="form-control">

        @if($news->image)
            <div class="mt-2">
                <img src="{{ asset('storage/' . $news->image) }}" width="150">
            </div>
        @endif
    </div>

    <div class="mb-3">
        <label>Дата публикации</label>
        <input
            type="date"
            name="published_at"
            class="form-control"
            value="{{ old('published_at', optional($news->published_at)->format('Y-m-d')) }}"
        >
    </div>

    <button type="submit" class="btn btn-primary">
        Обновить
    </button>
</form>
