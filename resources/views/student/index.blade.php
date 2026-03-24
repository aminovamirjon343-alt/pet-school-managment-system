<a href="{{route('students.create')}}">+ Добавить</a>

<table border="1">
    <tr>
        <th>Id</th>
        <th>user_id</th>
        <th>school_id</th>
        <th>class_id</th>
        <th>first_name</th>
        <th>last_name</th>
        <th>birth_date</th>
        <th>gender</th>
        <th>address</th>
        <th>phone</th>
        <th>Действия</th>
        <th>Time</th>
        <th>Обновлён</th>
    </tr>
    @foreach($students as $student)
        <tr>
            <td>{{$student->id}}</td>
            <td>{{$student->user_id}}</td>
            <td>{{$student->school_id}}</td>
            <td>{{$student->class_id}}</td>
            <td>{{$student->first_name}}</td>
            <td>{{$student->last_name}}</td>
            <td>{{$student->birth_date}}</td>
            <td>{{$student->gender}}</td>
            <td>{{$student->address}}</td>
            <td>{{$student->phone}}</td>
            <td>
                <a href="{{route('students.edit',$student)}}">Редактировать</a>
                <a href="{{route('students.show',$student)}}">Показать</a>
                <form action="{{route('students.destroy',$student)}}"   method="POST">
                    @csrf
                    @method('delete')
                    <button type="submit">Удалить</button>
                </form>
            </td>
            <td>{{ $student->created_at ? $student->created_at->format('d.m.Y H:i') : '' }}</td>
            <td>{{ $student->updated_at ? $student->updated_at->format('d.m.Y H:i') : '' }}</td>
        </tr>
    @endforeach
</table>
