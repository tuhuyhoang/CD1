@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Dashboard</h2>

    {{-- Thong ke tong quan --}}
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            @include('components.card', [
                'title' => 'Tong khoa hoc',
                'value' => $totalCourses,
                'color' => 'primary'
            ])
        </div>
        <div class="col-md-3 mb-3">
            @include('components.card', [
                'title' => 'Tong hoc vien',
                'value' => $totalStudents,
                'color' => 'success'
            ])
        </div>
        <div class="col-md-3 mb-3">
            @include('components.card', [
                'title' => 'Tong doanh thu',
                'value' => number_format($totalRevenue) . ' VND',
                'color' => 'warning'
            ])
        </div>
        <div class="col-md-3 mb-3">
            @include('components.card', [
                'title' => 'Khoa hoc noi bat',
                'value' => $topCourse ? $topCourse->name : 'Chua co',
                'color' => 'info'
            ])
        </div>
    </div>

    <div class="row">
        {{-- 5 khoa hoc moi nhat --}}
        <div class="col-md-7 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">5 khoa hoc moi nhat</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Ten khoa hoc</th>
                                <th>Gia</th>
                                <th>Trang thai</th>
                                <th>Ngay tao</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestCourses as $course)
                                <tr>
                                    <td>{{ $course->name }}</td>
                                    <td>{{ number_format($course->price) }} VND</td>
                                    <td>@include('components.badge', ['status' => $course->status])</td>
                                    <td>{{ $course->created_at->format('d/m/Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Chua co du lieu</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Thong ke doanh thu theo khoa hoc --}}
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Thong ke theo khoa hoc</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Khoa hoc</th>
                                <th>Hoc vien</th>
                                <th>Doanh thu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($courseStats as $stat)
                                <tr>
                                    <td>{{ $stat['name'] }}</td>
                                    <td>{{ $stat['students'] }}</td>
                                    <td>{{ number_format($stat['revenue']) }} VND</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Chua co du lieu</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
