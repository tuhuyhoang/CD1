@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Danh sach bai hoc</h2>
        <a href="{{ route('lessons.create') }}" class="btn btn-primary">
            + Them bai hoc
        </a>
    </div>

    {{-- Loc theo khoa hoc --}}
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('lessons.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Loc theo khoa hoc</label>
                        <select name="course_id" class="form-select">
                            <option value="">-- Tat ca khoa hoc --</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}"
                                    {{ request('course_id') == $course->id ? 'selected' : '' }}>
                                    {{ $course->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary">Loc</button>
                        <a href="{{ route('lessons.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Khoa hoc</th>
                        <th>Tieu de</th>
                        <th>Thu tu</th>
                        <th>Video URL</th>
                        <th>Thao tac</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lessons as $lesson)
                        <tr>
                            <td>{{ $lesson->id }}</td>
                            <td>{{ $lesson->course->name ?? 'N/A' }}</td>
                            <td>{{ $lesson->title }}</td>
                            <td>{{ $lesson->order }}</td>
                            <td>
                                @if($lesson->video_url)
                                    <a href="{{ $lesson->video_url }}" target="_blank">Xem video</a>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('lessons.edit', $lesson->id) }}"
                                   class="btn btn-warning btn-sm">Sua</a>

                                <form action="{{ route('lessons.destroy', $lesson->id) }}"
                                      method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('Ban co chac muon xoa?')">
                                        Xoa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Chua co bai hoc nao
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
