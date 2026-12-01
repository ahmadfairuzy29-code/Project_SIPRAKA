@extends('layouts.employee')
@section('title', 'Absen Masuk')
@section('content')
    @include('employee.partials.attendance-camera', ['mode' => 'check-in'])
@endsection