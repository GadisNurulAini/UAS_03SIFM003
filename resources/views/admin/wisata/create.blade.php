@extends('layouts.admin')

@section('title', 'Tambah Wisata')
@section('judul', 'Tambah Data Wisata')

@section('content')
<div class="card p-6">
    <form action="{{ route('admin.wisata.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @include('admin.wisata._form')
    </form>
</div>
@endsection