<!-- resources/views/grads/show.blade.php -->

<h2>Детали оценки</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <td>{{ $grad->id }}</td>
    </tr>
    <tr>
        <th>Студент</th>
        <td>{{ $grad->student ? $grad->student->last_name . ' ' . $grad->student->first_name : '-' }}</td>
    </tr>
    <tr>
        <th>Предмет</th>
        <td>{{ $grad->subject->name ?? '-' }}</td>
    </tr>
    <tr>
        <th>Учитель</th>
        <td>{{ $grad->teacher ? $grad->teacher->last_name . ' ' . $grad->teacher->first_name : '-' }}</td>
    </tr>
    <tr>
        <th>Оценка</th>
        <td>{{ $grad->grade }}</td>
    </tr>
    <tr>
        <th>Дата</th>
        <td>{{ $grad->date }}</td>
    </tr>
    <tr>
        <th>Комментарий</th>
        <td>{{ $grad->comment }}</td>
    </tr>
    <tr>
        <th>Создано</th>
        <td>{{ $grad->created_at ? $grad->created_at->format('d.m.Y H:i') : '-' }}</td>
    </tr>
    <tr>
        <th>Обновлено</th>
        <td>{{ $grad->updated_at ? $grad->updated_at->format('d.m.Y H:i') : '-' }}</td>
    </tr>
</table>

<br>
<a href="{{ route('grads.index') }}">Назад к списку оценок</a>
<a href="{{ route('grads.edit', $grad->id) }}">Редактировать</a>
<form action="{{ route('grads.destroy', $grad->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit">Удалить</button>
</form>
