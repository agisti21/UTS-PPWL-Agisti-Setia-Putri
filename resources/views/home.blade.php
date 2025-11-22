@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">Selamat Datang, {{ Auth::user()->name ?? 'Admin' }}</h4>
</div>
@endsection
