@extends('admin.layouts.app')

@section('content')

    <div class="card-box fade-up">
        <div class="card-box-header">
            <h6>Предметы</h6>
            <a href="{{ route('subjects.create') }}" class="btn-brown">+ Добавить</a>
        </div>

        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Название</th>
                    <th>Действия</th>
                </tr>
                </thead>

                <tbody>
                @foreach($subjects as $index => $subject)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $subject->name }}</td>
                        <td>
                            <a href="{{ route('subjects.edit', $subject) }}" class="action-btn edit">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('subjects.destroy', $subject) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button class="action-btn delete">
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

@endsection
