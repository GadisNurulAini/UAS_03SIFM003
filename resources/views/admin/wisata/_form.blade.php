@csrf

<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label for="id_wisata" class="label">ID Wisata</label>
        <input type="number" inputmode="numeric" min="1" id="id_wisata" name="id_wisata"
            value="{{ old('id_wisata', $wisata->id_wisata ?? ($idBerikut ?? '')) }}"
            class="input @error('id_wisata') invalid @enderror">
        @error('id_wisata') <p class="pesan-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="nama_wisata" class="label">Nama Wisata</label>
        <input type="text" id="nama_wisata" name="nama_wisata"
            value="{{ old('nama_wisata', $wisata->nama_wisata ?? '') }}"
            class="input @error('nama_wisata') invalid @enderror">
        @error('nama_wisata') <p class="pesan-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="lokasi" class="label">Lokasi</label>
        <input type="text" id="lokasi" name="lokasi"
            value="{{ old('lokasi', $wisata->lokasi ?? '') }}"
            class="input @error('lokasi') invalid @enderror">
        @error('lokasi') <p class="pesan-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="harga_tiket" class="label">Harga Tiket (Rp)</label>
        <input type="text" inputmode="numeric" id="harga_tiket" name="harga_tiket"
            value="{{ old('harga_tiket', isset($wisata) ? number_format($wisata->harga_tiket, 0, ',', '.') : '') }}"
            class="input @error('harga_tiket') invalid @enderror">
        @error('harga_tiket') <p class="pesan-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="jam_operasional" class="label">Jam Operasional</label>
        <input type="text" id="jam_operasional" name="jam_operasional"
            value="{{ old('jam_operasional', $wisata->jam_operasional ?? '') }}"
            class="input @error('jam_operasional') invalid @enderror">
        @error('jam_operasional') <p class="pesan-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="deskripsi" class="label">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="3"
            class="input @error('deskripsi') invalid @enderror">{{ old('deskripsi', $wisata->deskripsi ?? '') }}</textarea>
        @error('deskripsi') <p class="pesan-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="gambar" class="label">
            Gambar
        </label>
        <input type="file" id="gambar" name="gambar" accept="image/*"
            class="input file:mr-3 file:rounded-md file:border-0 file:bg-laut-100 file:px-3 file:py-1 file:text-laut-900 @error('gambar') invalid @enderror">
        @error('gambar') <p class="pesan-error">{{ $message }}</p>
        @enderror

        <img id="preview" alt="Pratinjau gambar"
            src="{{ isset($wisata) ? $wisata->gambar_url : '' }}"
            class="mt-3 max-h-44 rounded-lg {{ isset($wisata) && $wisata->gambar_url ? '' : 'hidden' }}">
    </div>
</div>

<div class="mt-6 flex gap-2">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.wisata.index') }}" class="btn btn-gray">Batal</a>
</div>

@push('scripts')
<script>
    // Pratinjau gambar
    document.getElementById('gambar').addEventListener('change', function () {
        const img = document.getElementById('preview');
        if (this.files && this.files[0]) {
            img.src = URL.createObjectURL(this.files[0]);
            img.classList.remove('hidden');
        }
    });

    // Format harga otomatis: 150000 -> 150.000
    const harga = document.getElementById('harga_tiket');
    function formatHarga() {
        const angka = harga.value.replace(/\D/g, '');
        harga.value = angka ? Number(angka).toLocaleString('id-ID') : '';
    }
    harga.addEventListener('input', formatHarga);
    formatHarga();
</script>
@endpush