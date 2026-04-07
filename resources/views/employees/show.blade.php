@extends('layouts.master')

@section('title', 'Chi tiết nhân viên')

@section('content')
    <h2>Chi tiết nhân viên</h2>

    <p>Tên: {{ $employee->name }}</p>
    <p>Email: {{ $employee->email }}</p>
    <p>Chức vụ: {{ $employee->position }}</p>

    <a href="{{ route('employees.index') }}">Quay lại</a>
@endsection