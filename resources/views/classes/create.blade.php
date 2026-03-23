<form action="{{ route('classes.store') }}" method="post">
    @csrf
    <label>Школа ID</label>
    <input type="text" name="school_id"><br>

    <label>Название класса</label>
    <input type="text" name="name"><br>

    <label>Teacher ID</label>
    <input type="text" name="teacher_id"><br>

    <label>Год</label>
    <input type="text" name="year"><br>

    <button type="submit">Сохранить</button>
</form>
