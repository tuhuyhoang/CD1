@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Khoa hoc da xoa</h2>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">
            Quay lai
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Ten khoa hoc</th>
                        <th>Gia</th>
                        <th>Ngay xoa</th>
                        <th>Thao tac</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($courses as $course)
                        <tr>
                            <td>{{ $course->id }}</td>
                            <td>{{ $course->name }}</td>
                            <td>{{ number_format($course->price) }} VND</td>
                            <td>{{ $course->deleted_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <form action="{{ route('courses.restore', $course->id) }}"
                                      method="POST" style="display:inline-block;">
                                    @csrf
                                    <button class="btn btn-success btn-sm">
                                        Khoi phuc
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Khong co khoa hoc nao trong thung rac
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $courses->links() }}
    </div>
</div>
@endsection
