@extends('admin.layouts.app')

@section('content')

    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>📅 Расписание</h2>
            <a href="{{ route('schedules.create') }}" class="btn btn-primary">
                + Добавить
            </a>
        </div>

        <div class="card shadow">
            <div class="card-body">

                <table class="table table-bordered table-hover table-striped align-middle text-center">
                    <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Класс</th>
                        <th>Предмет</th>
                        <th>Учитель</th>
                        <th>День</th>
                        <th>Урок</th>
                        <th>Время</th>
                        <th>Действия</th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse($schedules as $schedule)
                        <tr>
                            <td>{{ $schedule->id }}</td>

                            <td>
                                {{ $schedule->class->name ?? '-' }}
                            </td>

                            <td>
                                {{ $schedule->subject->name ?? '-' }}
                            </td>

                            <td>
                                {{ $schedule->teacher->first_name ?? '-' }}
                            </td>

                            <td>
                            <span class="badge bg-info text-dark">
                                {{ $schedule->day_of_week }}
                            </span>
                            </td>

                            <td>
                            <span class="badge bg-secondary">
                                {{ $schedule->lesson_number }}
                            </span>
                            </td>

                            <td>
                                <small>
                                    {{ $schedule->start_time }} - {{ $schedule->end_time }}
                                </small>
                            </td>

                            <td>
                                <a href="{{ route('schedules.show', $schedule->id) }}"
                                   class="btn btn-sm btn-success">
                                    👁
                                </a>

                                <a href="{{ route('schedules.edit', $schedule->id) }}"
                                   class="btn btn-sm btn-warning">
                                    ✏️
                                </a>

                                <form action="{{ route('schedules.destroy', $schedule->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Удалить?')">
                                        🗑
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="text-muted">
                                Нет данных 😢
                            </td>
                        </tr>
                    @endforelse
                    </tbody>

                </table>

            </div>
        </div>

    </div>

@endsection
