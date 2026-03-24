<form action="{{ route('classes.update', $class->id) }}" method="post">
    @csrf
    @method('PUT')

    <label>Школа</label>
    <select name="school_id" required>
        <option value="">-- Выберите школу --</option>
        @foreach($schools as $school)
            <option value="{{ $school->id }}" @if($school->id == $class->school_id) selected @endif>
                {{ $school->name }}
            </option>
        @endforeach
    </select><br>

    <label>Название класса</label>
    <input type="text" name="name" value="{{ $class->name }}" required><br>

    <label>Учитель</label>
    <select name="teacher_id" required>
        <option value="">-- Выберите учителя --</option>
        @foreach($teachers as $teacher)
            <option value="{{ $teacher->id }}" @if($teacher->id == $class->teacher_id) selected @endif>
                {{ $teacher->first_name }} {{ $teacher->last_name }}
            </option>
        @endforeach
    </select><br>

    <label>Год</label>
    <input type="text" name="year" value="{{ $class->year }}" required><br>

    <button type="submit">Обновить</button>
</form>
