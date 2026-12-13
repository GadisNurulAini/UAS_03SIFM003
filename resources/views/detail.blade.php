@extends('layouts.public')

@section('title', $wisata->nama_wisata . ' - ' . config('app.name'))

@section('content')
<section class="bg-laut-50 py-12">
    <div class="mx-auto max-w-6xl px-4">
        <a href="{{ route('home') }}#destinasi" class="mb-4 inline-block text-sm text-laut-700 hover:text-laut-900">&larr; Kembali ke daftar</a>

        <div class="grid items-start gap-8 lg:grid-cols-2">
            @if ($wisata->gambar_url)
                <img src="{{ $wisata->gambar_url }}" alt="{{ $wisata->nama_wisata }}"
                    class="aspect-[4/3] w-full rounded-2xl object-cover">
            @else
                <div class="flex aspect-[4/3] items-center justify-center rounded-2xl bg-laut-100 text-5xl text-laut-700">
                    <i class="bi bi-image"></i>
                </div>
            @endif

            <div>
                <h1 class="text-3xl font-extrabold">{{ $wisata->nama_wisata }}</h1>
                <p class="meta mt-1"><i class="bi bi-geo-alt"></i> {{ $wisata->lokasi }}</p>

                <dl class="my-6 grid max-w-sm grid-cols-[8rem_1fr] gap-y-2 text-sm">
                    <dt class="font-semibold">Harga tiket</dt>
                    <dd class="harga">{{ $wisata->harga_format }}</dd>
                    <dt class="font-semibold">Jam buka</dt>
                    <dd>{{ $wisata->jam_operasional }}</dd>
                </dl>

                @if ($wisata->deskripsi)
                    <p class="max-w-prose leading-relaxed">{{ $wisata->deskripsi }}</p>
                @endif
            </div>
        </div>
    </div>
</section>

@if ($lainnya->isNotEmpty())
<section class="mx-auto max-w-6xl px-4 py-12">
    <h2 class="mb-4 text-lg font-bold">Destinasi lainnya</h2>
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($lainnya as $w)
        <a href="{{ route('detail', $w) }}" class="card block overflow-hidden transition hover:shadow-lg hover:shadow-laut-500/20">
            @if ($w->gambar_url)
                <img src="{{ $w->gambar_url }}" alt="{{ $w->nama_wisata }}" class="aspect-[4/3] w-full object-cover">
            @else
                <div class="flex aspect-[4/3] items-center justify-center bg-laut-100 text-4xl text-laut-700"><i class="bi bi-image"></i></div>
            @endif
            <div class="p-4">
                <h3 class="font-bold">{{ $w->nama_wisata }}</h3>
                <div class="mt-1 flex justify-between">
                    <span class="harga">{{ $w->harga_format }}</span>
                    <span class="meta">{{ $w->lokasi }}</span>
                </div>
            </div>
        </a>
        @endforeach
    </div>
</section>
@endif
@endsection