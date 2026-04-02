<a href="{{route('subjects.create')}}">+ Добавить</a>

<table border="1">
    <tr>
        <th>Id</th>
        <th>name</th>
        <th>Описания</th>
        <th>Действия</th>
        <th>Time</th>
        <th>Обновлён</th>
    </tr>
    @foreach($subjects as $index=>$subject)
        <tr>
            <td>{{$index + 1}}</td>
            <td>{{$subject->name}}</td>
            <td>{{$subject->description}}</td>
            <td>
                <a href="{{route('subjects.edit',$subject)}}">Редактировать</a>
                <a href="{{route('subjects.show',$subject)}}">Показать</a>
                <form action="{{route('subjects.destroy',$subject)}}"   method="POST">
                    @csrf
                    @method('delete')
                    <button type="submit">Удалить</button>
                </form>
            </td>
            <td>{{ $subject->created_at ? $subject->created_at->format('d.m.Y H:i') : '' }}</td>
            <td>{{ $subject->updated_at ? $subject->updated_at->format('d.m.Y H:i') : '' }}</td>
        </tr>
    @endforeach
</table>
