@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h4 class="mb-0">Them bai hoc</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('lessons.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Khoa hoc <span class="text-danger">*</span></label>
                    <select name="course_id" class="form-select @error('course_id') is-invalid @enderror">
                        <option value="">-- Chon khoa hoc --</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}"
                                {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                {{ $course->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('course_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tieu de <span class="text-danger">*</span></label>
                    <input type="text" name="title"
                           class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title') }}">
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Noi dung <span class="text-danger">*</span></label>
                    <textarea name="content" rows="5"
                              class="form-control @error('content') is-invalid @enderror">{{ old('content') }}</textarea>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Video URL</label>
                    <input type="text" name="video_url"
                           class="form-control @error('video_url') is-invalid @enderror"
                           value="{{ old('video_url') }}" placeholder="https://...">
                    @error('video_url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Thu tu <span class="text-danger">*</span></label>
                    <input type="number" name="order"
                           class="form-control @error('order') is-invalid @enderror"
                           value="{{ old('order', 1) }}" min="1">
                    @error('order')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Luu</button>
                    <a href="{{ route('lessons.index') }}" class="btn btn-secondary">Huy</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
