@extends('admin.layouts.app')

@section('content')

    <div class="container-fluid">

        <!-- Заголовок -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>📚 Список студентов</h3>
            <a href="{{ route('students.create') }}" class="btn btn-primary">
                + Добавить
            </a>
        </div>

        <!-- Карточка -->
        <div class="card shadow-sm p-3">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>School</th>
                        <th>Class</th>
                        <th>Имя</th>
                        <th>Фамилия</th>
                        <th>Телефон</th>
                        <th width="180">Действия</th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse($students as $index => $student)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $student->user->name ?? '-' }}</td>
                            <td>{{ $student->school->name ?? '-' }}</td>
                            <td>{{ $student->class->name ?? '-' }}</td>
                            <td>{{ $student->first_name }}</td>
                            <td>{{ $student->last_name }}</td>
                            <td>{{ $student->phone }}</td>

                            <td>
                                <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-info">👁</a>
                                <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning">✏️</a>

                                <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Удалить?')">🗑</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                Нет студентов
                            </td>
                        </tr>
                    @endforelse
                    </tbody>

                </table>
            </div>

        </div>

    </div>

@endsection
