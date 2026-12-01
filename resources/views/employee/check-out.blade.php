@extends('layouts.employee')
@section('title', 'Absen Pulang')
@section('content')
    @include('employee.partials.attendance-camera', ['mode' => 'check-out'])
@endsection