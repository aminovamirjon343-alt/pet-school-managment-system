<a href="{{route('lessons.create')}}">+Добавить</a>

<table border="1">
    <tr>
        <th>Id</th>
        <th>Subject_id</th>
        <th>Teacher_id</th>
        <th>Day_of_week</th>
        <th>Start_time</th>
        <th>End_time</th>
        <th>Действия</th>
        <th> time</th>
        <th>Обновлён</th>
    </tr>
    @foreach($lessons as $index => $lesson)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ optional($lesson->subject)->name ?? '-' }}</td>
            <td>{{ $lesson->teacher->full_name ?? '-' }}</td>
            <td>{{$lesson->day_of_week}}</td>
            <td>{{$lesson->start_time}}</td>
            <td>{{$lesson->end_time}}</td>
            <td>
                <a href="{{route('lessons.edit',$lesson)}}">Edit</a>
                <a href="{{route('lessons.show' , $lesson)}}">Show</a>
                <form action="{{route('lessons.destroy' , $lesson)}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Удалить</button>
                </form>
            </td>
            <td>{{ $lesson->created_at ? $lesson->created_at->format('d.m.Y H:i') : '' }}</td>
            <td>{{ $lesson->updated_at ? $lesson->updated_at->format('d.m.Y H:i') : '' }}</td>
        </tr>
    @endforeach
</table>
