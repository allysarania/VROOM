@extends('layouts.admin')

@section('title', 'Tambah Layanan')

@section('content')
<form method="POST" action="{{ route('admin.services.store') }}" class="max-w-lg rounded-xl bg-white p-6 shadow">
    @csrf
    @include('admin.services._form')
</form>
@endsection