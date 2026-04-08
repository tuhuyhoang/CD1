@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Danh sach hoc vien dang ky</h2>
        <a href="{{ route('enrollments.create') }}" class="btn btn-primary">
            + Dang ky moi
        </a>
    </div>

    {{-- Loc theo khoa hoc --}}
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('enrollments.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Loc theo khoa hoc</label>
                        <select name="course_id" class="form-select">
                            <option value="">-- Tat ca khoa hoc --</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}"
                                    {{ request('course_id') == $course->id ? 'selected' : '' }}>
                                    {{ $course->name }} ({{ $course->enrollments_count }} hoc vien)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary">Loc</button>
                        <a href="{{ route('enrollments.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Tong so hoc vien --}}
    <div class="mb-3">
        <span class="badge bg-info fs-6">Tong so: {{ $totalStudents }} hoc vien</span>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Hoc vien</th>
                        <th>Email</th>
                        <th>Khoa hoc</th>
                        <th>Ngay dang ky</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($enrollments as $enrollment)
                        <tr>
                            <td>{{ $enrollment->id }}</td>
                            <td>{{ $enrollment->student->name ?? 'N/A' }}</td>
                            <td>{{ $enrollment->student->email ?? 'N/A' }}</td>
                            <td>{{ $enrollment->course->name ?? 'N/A' }}</td>
                            <td>{{ $enrollment->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Chua co hoc vien dang ky
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
