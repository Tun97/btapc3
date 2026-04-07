@extends('layouts.master')

@section('title', 'Thêm nhân viên')

@section('content')
<h2>Thêm nhân viên</h2>

<form method="POST" action="{{ route('employees.store') }}">
    @csrf

    <div>
        <label>Tên</label>
        <input type="text" name="name" value="{{ old('name') }}">
    </div>

    <div>
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}">
    </div>

    <div>
        <label>Chức vụ</label>
        <input type="text" name="position" value="{{ old('position') }}">
    </div>

    <button type="submit">Save</button>
</form>

@if ($errors->any())
<ul>
    @foreach ($errors->all() as $error)
    <li>{{ $error }}</li>
    @endforeach
</ul>
@endif
@endsection