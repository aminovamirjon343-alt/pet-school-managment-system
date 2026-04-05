@extends('admin.layouts.app')

@section('content')

    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>📰 Новости</h2>
            <a href="{{ route('news.create') }}" class="btn btn-primary">
                + Добавить новость
            </a>
        </div>

        <div class="card shadow">
            <div class="card-body">

                <table class="table table-bordered table-hover align-middle text-center">

                    <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Школа</th>
                        <th>Заголовок</th>
                        <th>Контент</th>
                        <th>Дата</th>
                        <th>Фото</th>
                        <th>Действия</th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse($news as $new)
                        <tr>
                            <td>{{ $new->id }}</td>

                            <td>
                                {{ $new->school->name ?? '-' }}
                            </td>

                            <td>
                                <strong>{{ $new->title }}</strong>
                            </td>

                            <td style="max-width: 200px;">
                                {{ \Illuminate\Support\Str::limit($new->content, 50) }}
                            </td>

                            <td>
                                {{ $new->published_at
                                    ? \Carbon\Carbon::parse($new->published_at)->format('d.m.Y')
                                    : '-'
                                }}
                            </td>

                            <td>
                                @if($new->image)
                                    <img src="{{ asset('storage/' . $new->image) }}"
                                         width="80"
                                         class="rounded">
                                @else
                                    <span class="text-muted">Нет</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('news.show', $new->id) }}"
                                   class="btn btn-sm btn-success">
                                    👁
                                </a>

                                <a href="{{ route('news.edit', $new->id) }}"
                                   class="btn btn-sm btn-warning">
                                    ✏️
                                </a>

                                <form action="{{ route('news.destroy', $new->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Удалить новость?')">
                                        🗑
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-muted">
                                Нет новостей 😢
                            </td>
                        </tr>
                    @endforelse
                    </tbody>

                </table>

            </div>
        </div>

    </div>

@endsection
