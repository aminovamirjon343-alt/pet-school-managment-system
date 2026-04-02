<form action="{{route('grads.update', $grad->id)}}" method="post">
    @csrf
    @method('PUT')

    <label>Student</label>
    <select name="student_id" required>
        <option value="">-- Выберите  --</option>
        @foreach($students as $student)
            <option value="{{ $student->id}}">{{ $student->last_name }}</option>
        @endforeach
    </select><br>

    <label>Subject</label>
    <select name="subject_id" required>
        <option value="">-- Выберите  --</option>
        @foreach($subjects as $subject)
            <option value="{{ $subject->id }}">{{ $subject->name }}</option>
        @endforeach
    </select><br>

    <label>Учитель</label>
    <select name="teacher_id" required>
        <option value="">-- Выберите учителя --</option>
        @foreach($teachers as $teacher)
            <option value="{{ $teacher->id }}">{{ $teacher->first_name }} {{ $teacher->last_name }}</option>
        @endforeach
    </select><br>

    <label>Grade</label>
    <input type="text" name="grade"><br>

    <label>Date</label>
    <input type="date" name="date"><br>

    <label>Comment</label>
    <input type="text" name="comment"><br>

    <button type="submit">Save</button>

</form>
