@extends('layouts.admin')

@section('title', 'Edit Layanan')

@section('content')
<form method="POST" action="{{ route('admin.services.update', $service) }}" class="max-w-lg rounded-xl bg-white p-6 shadow">
    @csrf
    @method('PUT')
    @include('admin.services._form')
</form>
@endsection