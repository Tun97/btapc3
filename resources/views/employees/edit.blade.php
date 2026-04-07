@extends('layouts.master')

@section('title', 'Sửa nhân viên')

@section('content')
    <h2>Sửa nhân viên</h2>

    <form method="POST" action="{{ route('employees.update', $employee->id) }}">
        @csrf
        @method('PUT')

        <div>
            <label>Tên</label>
            <input type="text" name="name" value="{{ old('name', $employee->name) }}">
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $employee->email) }}">
        </div>

        <div>
            <label>Chức vụ</label>
            <input type="text" name="position" value="{{ old('position', $employee->position) }}">
        </div>

        <button type="submit">Update</button>
    </form>
@endsection