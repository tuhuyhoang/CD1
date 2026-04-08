@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Quan ly khoa hoc</h2>
        <div>
            <a href="{{ route('courses.trashed') }}" class="btn btn-outline-secondary">
                Thung rac
            </a>
            <a href="{{ route('courses.create') }}" class="btn btn-primary">
                + Them khoa hoc
            </a>
        </div>
    </div>

    {{-- Form tim kiem va loc --}}
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('courses.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Ten khoa hoc</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ request('name') }}" placeholder="Tim kiem...">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Trang thai</label>
                        <select name="status" class="form-select">
                            <option value="">-- Tat ca --</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Gia tu</label>
                        <input type="number" name="price_min" class="form-control"
                               value="{{ request('price_min') }}" placeholder="Min">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Gia den</label>
                        <input type="number" name="price_max" class="form-control"
                               value="{{ request('price_max') }}" placeholder="Max">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Sap xep</label>
                        <select name="sort_by" class="form-select">
                            <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Ngay tao</option>
                            <option value="price" {{ request('sort_by') == 'price' ? 'selected' : '' }}>Gia</option>
                            <option value="enrollments_count" {{ request('sort_by') == 'enrollments_count' ? 'selected' : '' }}>So hoc vien</option>
                            <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Ten</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-primary w-100">Loc</button>
                    </div>
                </div>
                <input type="hidden" name="sort_dir" value="{{ request('sort_dir', 'desc') }}">
            </form>
        </div>
    </div>

    {{-- Bang danh sach --}}
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Anh</th>
                        <th>Ten khoa hoc</th>
                        <th>Gia</th>
                        <th>Trang thai</th>
                        <th>So bai hoc</th>
                        <th>So hoc vien</th>
                        <th>Thao tac</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($courses as $course)
                        <tr>
                            <td>{{ $course->id }}</td>
                            <td>
                                @if($course->image)
                                    <img src="{{ asset('storage/' . $course->image) }}" width="80" class="rounded">
                                @else
                                    <span class="text-muted">No image</span>
                                @endif
                            </td>
                            <td>{{ $course->name }}</td>
                            <td>{{ number_format($course->price) }} VND</td>
                            <td>@include('components.badge', ['status' => $course->status])</td>
                            <td>{{ $course->lessons_count }}</td>
                            <td>{{ $course->enrollments_count }}</td>
                            <td>
                                <a href="{{ route('courses.edit', $course->id) }}"
                                   class="btn btn-warning btn-sm">Sua</a>

                                <form action="{{ route('courses.destroy', $course->id) }}"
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
                            <td colspan="8" class="text-center text-muted py-4">
                                Chua co khoa hoc nao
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
