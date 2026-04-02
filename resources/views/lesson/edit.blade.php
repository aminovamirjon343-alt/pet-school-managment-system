<h2>Редактировать урок</h2>

    <form action="{{ route('lessons.update', $lesson->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Class</label>
        <select name="class_id" required>
            <option value="">-- Выберите --</option>
            @foreach($classes as $class)
                <option value="{{ $class->id }}"
                    {{ $lesson->class_id == $class->id}}>
                    {{ $class->name }}
                </option>
            @endforeach
        </select><br>

        <label>Subject</label>
        <select name="subject_id" required>
            <option value="">-- Выберите --</option>
            @foreach($subjects as $subject)
                <option value="{{ $subject->id }}"
                    {{ $lesson->subject_id == $subject->id}}>
                    {{ $subject->name }}
                </option>
            @endforeach
        </select><br>

        <label>Teacher</label>
        <select name="teacher_id" required>
            <option value="">-- Выберите --</option>
            @foreach($teachers as $teacher)
                <option value="{{ $teacher->id }}"
                    {{ $lesson->teacher_id == $teacher->id ? 'selected' : '' }}>
                    {{ $teacher->first_name . ' ' . $teacher->last_name }}
                </option>
            @endforeach
        </select><br>

        <label>День недели</label>
        <input type="text" name="day_of_week" value="{{ $lesson->day_of_week }}" required><br>

        <label>Начало урока</label>
        <input type="time" name="start_time" value="{{ $lesson->start_time }}" required><br>

        <label>Конец урока</label>
        <input type="time" name="end_time" value="{{ $lesson->end_time }}" required><br>

        <button type="submit">Обновить</button>
    </form>
