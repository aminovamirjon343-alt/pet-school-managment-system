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
                <form action="{{route('students.destroy',$student)}}"   method="POST">
                    @csrf
                    @method('delete')
                    <button type="submit">Удалить</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
