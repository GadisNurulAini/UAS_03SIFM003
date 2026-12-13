@extends('layouts.admin')
@section('title', 'Detail Wisata')
@section('judul', 'Detail Data Wisata')

@section('content')
<div class="card p-6">
    <div class="grid gap-6 md:grid-cols-3">
        @if ($wisata->gambar_url)
            <img src="{{ $wisata->gambar_url }}" alt="{{ $wisata->nama_wisata }}" class="aspect-[4/3] w-full rounded-lg object-cover">
        @else
            <div class="flex aspect-[4/3] items-center justify-center rounded-lg bg-laut-100 text-4xl text-laut-700"><i class="bi bi-image"></i></div>
        @endif

        <dl class="grid grid-cols-[9rem_1fr] content-start gap-y-3 text-sm md:col-span-2">
            <dt class="font-semibold">ID Wisata</dt><dd>{{ $wisata->id_wisata }}</dd>
            <dt class="font-semibold">Nama Wisata</dt><dd>{{ $wisata->nama_wisata }}</dd>
            <dt class="font-semibold">Lokasi</dt><dd>{{ $wisata->lokasi }}</dd>
            <dt class="font-semibold">Harga Tiket</dt><dd class="harga">{{ $wisata->harga_format }}</dd>
            <dt class="font-semibold">Jam Operasional</dt><dd>{{ $wisata->jam_operasional }}</dd>
            <dt class="font-semibold">Deskripsi</dt><dd>{{ $wisata->deskripsi ?: '-' }}</dd>
        </dl>
    </div>

    <div class="mt-6 flex gap-2">
        <a href="{{ route('admin.wisata.edit', $wisata) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('admin.wisata.index') }}" class="btn btn-gray">Kembali</a>
    </div>
</div>
@endsection