<form action="{{ route('classes.update', $class->id) }}" method="post">
    @csrf
    @method('PUT')

    <label>Школа ID</label>
    <input type="text" name="school_id" value="{{ $class->school_id }}"><br>

    <label>Название класса</label>
    <input type="text" name="name" value="{{ $class->name }}"><br>

    <label>Teacher ID</label>
    <input type="text" name="teacher_id" value="{{ $class->teacher_id }}"><br>

    <label>Год</label>
    <input type="text" name="year" value="{{ $class->year }}"><br>

    <button type="submit">Обновить</button>
</form>
