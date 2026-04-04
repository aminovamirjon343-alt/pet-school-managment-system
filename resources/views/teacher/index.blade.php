@extends('admin.layouts.app')

@section('title', 'Список учителей')

@section('content')

    <div class="card-box fade-up">

        <div class="card-box-header">
            <h6>
                <i class="bi bi-person-workspace me-2" style="color:var(--brown)"></i>
                Учителя
            </h6>

            <a href="{{ route('teachers.create') }}" class="btn-brown">
                <i class="bi bi-plus-lg"></i> Добавить учителя
            </a>
        </div>

        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Школа</th>
                    <th>Имя</th>
                    <th>Фамилия</th>
                    <th>Предмет</th>
                    <th>Телефон</th>
                    <th>Опыт</th>
                    <th>Действия</th>
                </tr>
                </thead>

                <tbody>
                @foreach($teachers as $index => $teacher)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>{{ $teacher->school->name ?? '-' }}</td>

                        <td>
                            <div class="user-cell">
                                <div class="av" style="background:linear-gradient(135deg,var(--brown),var(--brown-light))">
                                    {{ strtoupper(substr($teacher->first_name, 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-weight:600">{{ $teacher->first_name }}</div>
                                </div>
                            </div>
                        </td>

                        <td>{{ $teacher->last_name }}</td>
                        <td>{{ $teacher->subject->name ?? '-' }}</td>
                        <td>{{ $teacher->phone }}</td>
                        <td>{{ $teacher->experience }}</td>

                        <td>
                            <a href="{{ route('teachers.edit', $teacher) }}" class="action-btn edit">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <a href="{{ route('teachers.show', $teacher) }}" class="action-btn">
                                <i class="bi bi-eye"></i>
                            </a>

                            <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn delete">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach

                @if($teachers->isEmpty())
                    <tr>
                        <td colspan="8" class="text-center">Нет данных</td>
                    </tr>
                @endif

                </tbody>
            </table>
        </div>

    </div>

@endsection
