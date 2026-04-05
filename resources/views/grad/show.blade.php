@extends('admin.layouts.app')

@section('content')

    <div class="container mt-4">

        <h2 class="mb-4">📄 Оценка #{{ $grad->id }}</h2>

        <div class="card shadow">
            <div class="card-body">

                <table class="table table-bordered">

                    <tr>
                        <th>ID</th>
                        <td>{{ $grad->id }}</td>
                    </tr>

                    <tr>
                        <th>Ученик</th>
                        <td>{{ $grad->student->last_name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Предмет</th>
                        <td>{{ $grad->subject->name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Учитель</th>
                        <td>{{ $grad->teacher->first_name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Оценка</th>
                        <td>
                            <strong>{{ $grad->grade }}</strong>
                        </td>
                    </tr>

                    <tr>
                        <th>Дата</th>
                        <td>
                            {{ $grad->date
                                ? \Carbon\Carbon::parse($grad->date)->format('d.m.Y')
                                : '-'
                            }}
                        </td>
                    </tr>

                    <tr>
                        <th>Комментарий</th>
                        <td>{{ $grad->comment ?? '-' }}</td>
                    </tr>

                </table>

                <a href="{{ route('grads.edit', $grad->id) }}" class="btn btn-warning">
                    ✏️ Редактировать
                </a>

                <a href="{{ route('grads.index') }}" class="btn btn-secondary">
                    ⬅ Назад
                </a>

            </div>
        </div>

    </div>

@endsection
