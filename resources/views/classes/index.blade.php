@extends('admin.layouts.app')

@section('content')

    <div class="container py-4">

        <div class="card shadow-sm border-0 rounded-4">

            {{-- Header --}}
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">🏫 Классы</h5>

                <a href="{{ route('classes.create') }}" class="btn btn-brown btn-sm">
                    + Добавить
                </a>
            </div>

            {{-- Table --}}
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Школа</th>
                            <th>Класс</th>
                            <th>Учитель</th>
                            <th>Год</th>
                            <th class="text-end">Действия</th>
                        </tr>
                        </thead>

                        <tbody>
                        @forelse($classes as $index => $class)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ $class->school->name ?? '-' }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $class->name }}
                                </td>

                                <td>
                                    {{ $class->teacher->first_name ?? '' }}
                                    {{ $class->teacher->last_name ?? '' }}
                                </td>

                                <td>
                                    {{ $class->year }}
                                </td>

                                <td class="text-end">

                                    {{-- SHOW --}}
                                    <a href="{{ route('classes.show', $class->id) }}"
                                       class="btn btn-sm btn-outline-primary me-1"
                                       title="Просмотр">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    {{-- EDIT --}}
                                    <a href="{{ route('classes.edit', $class->id) }}"
                                       class="btn btn-sm btn-outline-warning me-1"
                                       title="Редактировать">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    {{-- DELETE --}}
                                    <form action="{{ route('classes.destroy', $class->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Удалить класс?')"
                                                title="Удалить">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    Нет данных
                                </td>
                            </tr>
                        @endforelse
                        </tbody>

                    </table>
                </div>

            </div>

        </div>

    </div>

@endsection
