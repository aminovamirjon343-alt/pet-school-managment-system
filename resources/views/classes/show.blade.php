@extends('admin.layouts.app')

@section('content')

    <div class="container py-4">

        <div class="card shadow-sm border-0 rounded-4">

            <div class="card-header bg-white border-0">
                <h5 class="mb-0 fw-semibold">
                    🏫 Класс: {{ $class->name }}
                </h5>
            </div>

            <div class="card-body">

                <table class="table table-bordered">

                    <tr>
                        <th width="200">Школа</th>
                        <td>{{ $class->school->name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Название</th>
                        <td class="fw-semibold">{{ $class->name }}</td>
                    </tr>

                    <tr>
                        <th>Учитель</th>
                        <td>
                            {{ $class->teacher->first_name ?? '' }}
                            {{ $class->teacher->last_name ?? '' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Год</th>
                        <td>{{ $class->year }}</td>
                    </tr>

                    <tr>
                        <th>Создано</th>
                        <td>
                            {{ $class->created_at ? $class->created_at->format('d.m.Y H:i') : '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Обновлено</th>
                        <td>
                            {{ $class->updated_at ? $class->updated_at->format('d.m.Y H:i') : '-' }}
                        </td>
                    </tr>

                </table>

                <div class="d-flex justify-content-between mt-3">

                    <a href="{{ route('classes.index') }}"
                       class="btn btn-outline-secondary">
                        ← Назад
                    </a>

                    <a href="{{ route('classes.edit', $class->id) }}"
                       class="btn btn-brown">
                        ✏️ Редактировать
                    </a>

                </div>

            </div>

        </div>

    </div>

@endsection
