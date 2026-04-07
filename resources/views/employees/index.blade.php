@extends('layouts.master')

@section('title', 'Danh sách nhân viên')

@section('content')
<h2>Danh sách nhân viên</h2>

<a href="{{ route('employees.create') }}">Thêm nhân viên</a>

@forelse($employees as $emp)
<p>
    {{ $emp->name }} - {{ $emp->email }} - {{ $emp->position }} - {{ $emp->department->name ?? 'Chưa có phòng ban' }}

    <a href="{{ route('employees.show', $emp->id) }}">Xem</a>
    <a href="{{ route('employees.edit', $emp->id) }}">Sửa</a>

<form action="{{ route('employees.destroy', $emp->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit">Xóa</button>
</form>
</p>
@empty
<p>Không có dữ liệu</p>
@endforelse
@endsection

{{ $employees->links() }}