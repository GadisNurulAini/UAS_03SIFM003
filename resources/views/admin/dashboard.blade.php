@extends('layouts.admin')

@section('title', 'Dashboard')
@section('judul', 'Dashboard')

@section('content')
<div class="card p-8">
    <div class="flex items-start gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-laut-900">Selamat datang,{{ auth()->user()->email }}!</h2>
            <div class="mt-5 flex flex-wrap gap-2">
                <a href="{{ route('admin.wisata.index') }}" class="btn btn-primary"><i class="bi bi-geo-alt"></i> Kelola Data Wisata</a>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-gray"><i class="bi bi-box-arrow-up-right"></i> Lihat Situs</a>
            </div>
        </div>
    </div>
</div>
@endsection