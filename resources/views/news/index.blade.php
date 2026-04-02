<h1>Новости</h1>
<a href="{{ route('news.create') }}">Добавить новость</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>School</th>
        <th>Заголовок</th>
        <th>Content</th>
        <th>Дата публикации</th>
        <th>Изображения</th>
        <th>Действия</th>
    </tr>
    @foreach($news as $new)
        <tr>
            <td>{{ $new->id }}</td>
            <td>{{ $new->school ? $new->school->name : '-' }}</td>
            <td>{{ $new->title }}</td>
            <td>{{ $new->content }}</td>
            <td>
                {{ $new->published_at
                    ? \Carbon\Carbon::parse($new->published_at)->format('d.m.Y')
                    : '-'
                }}
            </td>
            <td>
                @if($new->image)
                    <img src="{{ asset('storage/' . $new->image) }}" width="100" alt="Изображение">
                @else
                    Нет изображения
                @endif
            </td>
            <td>
                <a href="{{ route('news.edit', $new) }}" class="btn btn-sm btn-warning">
                    Редактировать
                </a>
               <a href="{{route('news.show',$new)}}">Show</a>
                <form action="{{ route('news.destroy', $new) }}" method="POST" style="display:inline-block">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Удалить новость?')">
                        Удалить
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
