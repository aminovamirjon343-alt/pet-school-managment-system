<form action="{{ route('classes.store') }}" method="post">
    @csrf

    <label>Школа</label>
    <select name="school_id" required>
        <option value="">-- Выберите школу --</option>
        @foreach($schools as $school)
            <option value="{{ $school->id }}">{{ $school->name }}</option>
        @endforeach
    </select><br>

    <label>Название класса</label>
    <input type="text" name="name" required><br>

    <label>Учитель</label>
    <select name="teacher_id" required>
        <option value="">-- Выберите учителя --</option>
        @foreach($teachers as $teacher)
            <option value="{{ $teacher->id }}">{{ $teacher->first_name }} {{ $teacher->last_name }}</option>
        @endforeach
    </select><br>

    <label>Год</label>
    <input type="text" name="year" required><br>

    <button type="submit">Сохранить</button>
</form>
