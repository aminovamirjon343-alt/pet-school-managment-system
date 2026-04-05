@extends('admin.layouts.app')

@section('content')
   

        <div class="container mt-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold">📰 {{ $news->title }}</h2>

                <div>
                    <a href="{{ route('news.index') }}" class="btn btn-outline-secondary">
                        ⬅ Назад
                    </a>

                    <a href="{{ route('news.edit', $news->id) }}" class="btn btn-warning">
                        ✏️ Изменить
                    </a>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <div class="row">

                        <!-- IMAGE -->
                        <div class="col-md-4 mb-3">
                            @if($news->image)
                                <img src="{{ asset('storage/' . $news->image) }}"
                                     class="img-fluid rounded shadow-sm"
                                     style="object-fit: cover;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center rounded"
                                     style="height:200px;">
                                    <span class="text-muted">Нет изображения</span>
                                </div>
                            @endif
                        </div>

                        <!-- INFO -->
                        <div class="col-md-8">

                            <table class="table table-bordered">

                                <tr>
                                    <th style="width: 200px;">Школа</th>
                                    <td>
                                <span class="badge bg-secondary">
                                    {{ $news->school->name ?? 'Не указана' }}
                                </span>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Заголовок</th>
                                    <td><strong>{{ $news->title }}</strong></td>
                                </tr>

                                <tr>
                                    <th>Содержание</th>
                                    <td>{{ $news->content }}</td>
                                </tr>

                                <tr>
                                    <th>Дата публикации</th>
                                    <td>
                                        {{ optional($news->published_at)->format('d.m.Y') ?? 'Не указана' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Создано</th>
                                    <td>
                                        <small class="text-muted">
                                            {{ optional($news->created_at)->format('d.m.Y H:i') }}
                                        </small>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Обновлено</th>
                                    <td>
                                        <small class="text-muted">
                                            {{ optional($news->updated_at)->format('d.m.Y H:i') }}
                                        </small>
                                    </td>
                                </tr>

                            </table>

                        </div>

                    </div>

                </div>
            </div>

        </div>

    @endsection
