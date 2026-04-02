<h1>Информация о новости: {{ $news->title }}</h1>

<table border="1" cellpadding="10">
    <tr>
        <th>Школа</th>
        <td>{{ $news->school->name ?? 'Не указана' }}</td>
    </tr>
    <tr>
        <th>Заголовок</th>
        <td>{{ $news->title }}</td>
    </tr>
    <tr>
        <th>Содержание</th>
        <td>{{ $news->content }}</td>
    </tr>

    <tr>
        <th>Изображение</th>
        <td>
            @if($news->image)
                <img src="{{ asset('storage/' . $news->image) }}" width="200" alt="Изображение новости">
            @else
                Нет изображения
            @endif
        </td>
    </tr>
    <tr>
        <th>Дата публикации</th>
        <td>{{ optional($news->published_at)->format('d.m.Y') ?? 'Не указана' }}</td>
    </tr>
    <tr>
        <th>Создано</th>
        <td>{{ optional($news->created_at)->format('d.m.Y H:i') ?? '' }}</td>
    </tr>
    <tr>
        <th>Обновлено</th>
        <td>{{ optional($news->updated_at)->format('d.m.Y H:i') ?? '' }}</td>
    </tr>
</table>

<br>
<a href="{{ route('news.index') }}">Назад</a> |
<a href="{{ route('news.edit', $news->id) }}">Изменить</a>
