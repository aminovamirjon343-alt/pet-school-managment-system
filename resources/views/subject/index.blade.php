@extends('admin.layouts.app')

@section('content')

    <div class="container py-4">

        <div class="card shadow-sm border-0 rounded-4">

            <div class="card-header d-flex justify-content-between align-items-center bg-white border-0">
                <h5 class="mb-0 fw-semibold">📚 Предметы</h5>

                <a href="{{ route('subjects.create') }}" class="btn btn-sm btn-brown px-3">
                    + Добавить
                </a>
            </div>

            <div class="card-body">

                <div class="table-responsive">
                    <table class="table align-middle table-hover">

                        <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Название</th>
                            <th>Описание</th>
                            <th class="text-end">Действия</th>
                        </tr>
                        </thead>

                        <tbody>
                        @foreach($subjects as $index => $subject)
                            <tr>
                                <td class="fw-semibold">{{ $index + 1 }}</td>

                                <td class="fw-semibold text-dark">
                                    {{ $subject->name }}
                                </td>

                                <td class="text-muted" style="max-width: 300px;">
                                    {{ Str::limit($subject->description, 80) }}
                                </td>

                                <td class="text-end">

                                    <a href="{{ route('subjects.edit', $subject) }}"
                                       class="btn btn-sm btn-outline-warning me-1">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="{{ route('subjects.show', $subject->id) }}"
                                       class="btn btn-sm btn-outline-primary me-1"
                                       title="Просмотр">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <form action="{{ route('subjects.destroy', $subject) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Удалить?')">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @endforeach
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </div>

@endsection
