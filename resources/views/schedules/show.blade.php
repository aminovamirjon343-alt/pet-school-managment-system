@extends('admin.layouts.app')

@section('content')

    <div class="container mt-4">

        <h2 class="mb-4">📄 Информация о расписании #{{ $schedule->id }}</h2>

        <div class="card shadow">
            <div class="card-body">

                <table class="table table-bordered">

                    <tr>
                        <th>ID</th>
                        <td>{{ $schedule->id }}</td>
                    </tr>

                    <tr>
                        <th>Класс</th>
                        <td>{{ $schedule->class->name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Предмет</th>
                        <td>{{ $schedule->subject->name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Учитель</th>
                        <td>{{ $schedule->teacher->first_name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>День</th>
                        <td>
                        <span class="badge bg-info text-dark">
                            {{ $schedule->day_of_week }}
                        </span>
                        </td>
                    </tr>

                    <tr>
                        <th>Урок</th>
                        <td>
                        <span class="badge bg-secondary">
                            {{ $schedule->lesson_number }}
                        </span>
                        </td>
                    </tr>

                    <tr>
                        <th>Время</th>
                        <td>
                            {{ $schedule->start_time }} - {{ $schedule->end_time }}
                        </td>
                    </tr>

                </table>

                <a href="{{ route('schedules.edit', $schedule->id) }}" class="btn btn-warning">
                    ✏️ Редактировать
                </a>

                <a href="{{ route('schedules.index') }}" class="btn btn-secondary">
                    ⬅ Назад
                </a>

            </div>
        </div>

    </div>

@endsection
