@extends('admin.layouts.app')

@section('content')

    <div class="container mt-4">

        <div class="d-flex justify-content-between mb-3">
            <h2>📊 Оценки</h2>
            <a href="{{ route('grads.create') }}" class="btn btn-primary">
                + Добавить
            </a>
        </div>

        <div class="card shadow">
            <div class="card-body">

                <table class="table table-bordered table-hover text-center align-middle">

                    <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Ученик</th>
                        <th>Предмет</th>
                        <th>Учитель</th>
                        <th>Оценка</th>
                        <th>Дата</th>
                        <th>Комментарий</th>
                        <th>Действия</th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse($grads as $grad)
                        <tr>
                            <td>{{ $grad->id }}</td>

                            <td>{{ $grad->student->last_name ?? '-' }}</td>

                            <td>{{ $grad->subject->name ?? '-' }}</td>

                            <td>{{ $grad->teacher->first_name ?? '-' }}</td>

                            <!-- ЦВЕТ ОЦЕНКИ -->
                            <td>
                                @if($grad->grade >= 5)
                                    <span class="badge bg-success">{{ $grad->grade }}</span>
                                @elseif($grad->grade >= 4)
                                    <span class="badge bg-primary">{{ $grad->grade }}</span>
                                @elseif($grad->grade >= 3)
                                    <span class="badge bg-warning text-dark">{{ $grad->grade }}</span>
                                @else
                                    <span class="badge bg-danger">{{ $grad->grade }}</span>
                                @endif
                            </td>

                            <td>
                                {{ $grad->date
                                    ? \Carbon\Carbon::parse($grad->date)->format('d.m.Y')
                                    : '-'
                                }}
                            </td>

                            <td>{{ $grad->comment ?? '-' }}</td>

                            <td>
                                <a href="{{ route('grads.show', $grad->id) }}"
                                   class="btn btn-sm btn-success">👁</a>

                                <a href="{{ route('grads.edit', $grad->id) }}"
                                   class="btn btn-sm btn-warning">✏️</a>

                                <form action="{{ route('grads.destroy', $grad->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Удалить?')">
                                        🗑
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="text-muted">
                                Нет оценок 😢
                            </td>
                        </tr>
                    @endforelse
                    </tbody>

                </table>

            </div>
        </div>

    </div>

@endsection
