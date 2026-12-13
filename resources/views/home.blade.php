@extends('layouts.public')

@section('title', config('app.name') . ' - Temukan Tempat Liburan')

@section('content')
@php
    $bg      = \App\Models\Pengaturan::url('bg_frontend');
    $nomorWa = preg_replace('/\D/', '', config('kontak.whatsapp'));
    $akunIg  = ltrim(config('kontak.instagram'), '@');
@endphp

<section class="bg-gambar relative text-white" @if($bg) style="--bg: url('{{ $bg }}')" @endif>
    <div class="mx-auto max-w-6xl px-4 pb-32 pt-24">
        <h1 class="mb-4 text-4xl font-extrabold leading-tight tracking-tight md:text-5xl">
            Temukan Tempat Wisata Yang Menarik <br> Penjelajah!!
        </h1>
        <p class="mb-8 max-w-xl text-lg text-white/90">
            Lihat lokasi, harga tiket, dan jam buka sebelum berangkat.
        </p>
        <div class="grid max-w-2xl gap-3 sm:grid-cols-3">
            <input type="search" id="cari" placeholder="Cari nama wisata atau lokasi wisata"
                aria-label="Cari wisata" class="input !py-3 sm:col-span-2">
        </div>
    </div>
    <svg class="absolute -bottom-px left-0 h-14 w-full" viewBox="0 0 1440 60" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path fill="#ffffff" d="M0,30 C240,60 480,0 720,25 C960,50 1200,55 1440,20 L1440,60 L0,60 Z"/>
    </svg>
</section>

<section id="destinasi" class="mx-auto max-w-6xl px-4 py-14">
    <div class="mb-6 flex items-end justify-between">
        <h2 class="text-xl font-bold">Daftar Destinasi</h2>
        <span class="meta"><span id="jumlah">{{ $wisatas->count() }}</span> tempat</span>
    </div>

    @if ($wisatas->isEmpty())
        <div class="meta py-12 text-center">Belum ada data wisata.</div>
    @else
    <div id="daftar" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($wisatas as $w)
        @php
            $hargaTeks = $w->harga_tiket > 0 ? $w->harga_format . ' / tiket' : 'Gratis';
            $teksPesan = "Halo " . config('app.name') . ", saya ingin memesan tiket.\n\n"
                . "Wisata: {$w->nama_wisata}\n"
                . "Lokasi: {$w->lokasi}\n"
                . "Harga: {$hargaTeks}\n\n"
                . "Nama pemesan: \n"
                . "Jumlah tiket: \n"
                . "Tanggal kunjungan: ";
            $linkPesan = 'https://wa.me/' . $nomorWa . '?text=' . rawurlencode($teksPesan);
        @endphp

        <div class="item-wisata card group relative overflow-hidden transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-laut-500/20"
            data-cari="{{ strtolower($w->nama_wisata . ' ' . $w->lokasi) }}">
            @if ($w->gambar_url)
                <img src="{{ $w->gambar_url }}" alt="{{ $w->nama_wisata }}" class="aspect-[4/3] w-full object-cover">
            @else
                <div class="flex aspect-[4/3] items-center justify-center bg-laut-100 text-4xl text-laut-700">
                    <i class="bi bi-image"></i>
                </div>
            @endif

            <div class="p-4">
                <h3 class="text-lg font-bold">
                    {{-- Link ini diperluas menutupi seluruh kartu --}}
                    <a href="{{ route('detail', $w) }}" class="after:absolute after:inset-0">{{ $w->nama_wisata }}</a>
                </h3>
                <div class="meta"><i class="bi bi-geo-alt"></i> {{ $w->lokasi }}</div>
                <div class="meta mb-3"><i class="bi bi-clock"></i> {{ $w->jam_operasional }}</div>

                <div class="flex items-center justify-between gap-2">
                    <span class="harga">{{ $w->harga_format }}</span>

                    <a href="{{ $linkPesan }}" target="_blank" rel="noopener"
                        class="btn btn-primary btn-sm relative z-10" title="Pesan tiket {{ $w->nama_wisata }} lewat WhatsApp">
                        <i class="bi bi-whatsapp"></i> Pesan Tiket
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div id="kosong" class="meta hidden py-12 text-center">Tidak ada wisata yang cocok dengan pencarian Anda.</div>
    @endif
</section>


<section id="kontak" class="bg-laut-50 py-14">
    <div class="mx-auto max-w-6xl px-4">
        <h2 class="text-2xl font-extrabold text-laut-900">Hubungi Kami</h2>
        <div class="grid gap-6 lg:grid-cols-5">
            <div class="space-y-4 lg:col-span-2">
                <a href="https://wa.me/{{ $nomorWa }}" target="_blank" rel="noopener"
                    class="card flex items-center gap-4 p-5 transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-laut-500/20">
                    <div class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-2xl text-emerald-600">
                        <i class="bi bi-whatsapp"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="meta">WhatsApp</div>
                        <div class="font-bold">+{{ $nomorWa }}</div>
                    </div>
                </a>

                <a href="https://www.instagram.com/{{ $akunIg }}" target="_blank" rel="noopener"
                    class="card flex items-center gap-4 p-5 transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-laut-500/20">
                    <div class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-pink-100 text-2xl text-pink-600">
                        <i class="bi bi-instagram"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="meta">Instagram</div>
                        <div class="truncate font-bold">{{ '@' . $akunIg }}</div>
                    </div>
                </a>
            </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const cari = document.getElementById('cari');
    const daftar = document.getElementById('daftar');

    function terapkan() {
        if (!daftar) return;
        const q = cari.value.trim().toLowerCase();
        const items = [...daftar.querySelectorAll('.item-wisata')];

        let tampil = 0;
        items.forEach(el => {
            const cocok = el.dataset.cari.includes(q);
            el.classList.toggle('hidden', !cocok);
            if (cocok) tampil++;
        });
        document.getElementById('jumlah').textContent = tampil;
        document.getElementById('kosong').classList.toggle('hidden', tampil > 0);
    }

    cari.addEventListener('input', terapkan);

    (function () {
        const nomorWa = @json($nomorWa);
        const namaApp = @json(config('app.name'));

        const form = document.getElementById('form-pesan');
        const nama = document.getElementById('pesan-nama');
        const isi  = document.getElementById('pesan-isi');

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const namaVal = nama.value.trim();
            const isiVal  = isi.value.trim();

            document.getElementById('err-nama').classList.toggle('hidden', namaVal !== '');
            document.getElementById('err-isi').classList.toggle('hidden', isiVal !== '');
            nama.classList.toggle('invalid', namaVal === '');
            isi.classList.toggle('invalid', isiVal === '');

            if (!namaVal || !isiVal) return;

            const teks = 'Halo ' + namaApp + ', saya ' + namaVal + '.\n\n' + isiVal;
            const url  = 'https://wa.me/' + nomorWa + '?text=' + encodeURIComponent(teks);

            window.open(url, '_blank', 'noopener');
        });
    })();
</script>
@endpush