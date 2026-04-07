@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
<h2>Dashboard</h2>

<p>Tổng NV: {{ $totalEmp }}</p>
<p>Tổng PB: {{ $totalDep }}</p>

<h3>Nhân viên mới</h3>

@foreach($newEmp as $e)
<p>{{ $e->name }}</p>
@endforeach
@endsection