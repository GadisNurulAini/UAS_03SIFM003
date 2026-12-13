@extends('layouts.admin')

@section('title', 'Edit Wisata')
@section('judul', 'Edit Data Wisata')

@section('content')
<div class="card p-6">
    <form action="{{ route('admin.wisata.update', $wisata) }}" method="POST" enctype="multipart/form-data" novalidate>
        @method('PUT')
        @include('admin.wisata._form')
    </form>
</div>
@endsection