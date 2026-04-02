
        <h1>Добавить новость</h1>
        <a href="{{ route('news.index') }}" class="btn btn-secondary mb-3">Назад к списку</a>


        <form action="{{ route('news.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <label>Школа</label>
            <select name="school_id" required>
                <option value="">-- Выберите школу --</option>
                @foreach($schools as $school)
                    <option value="{{ $school->id }}">{{ $school->name }}</option>
                @endforeach
            </select><br>

            <div class="mb-3">
                <label>Заголовок</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
            </div>
            <div class="mb-3">
                <label>Содержание</label>
                <textarea name="content" class="form-control" rows="5" required>{{ old('content') }}</textarea>
            </div>
            <div class="mb-3">
                <label>Изображение</label>
                <input type="file" name="image" class="form-control">
            </div>
            <div class="mb-3">
                <label>Дата публикации</label>
                <input type="date" name="published_at" class="form-control" value="{{ old('published_at') }}">
            </div>
            <button class="btn btn-primary">Сохранить</button>
        </form>
