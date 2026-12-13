@extends('layouts.admin')

@section('title', 'Data Wisata')
@section('judul', 'Data Wisata')

@section('content')
<div class="card p-5">
    <div class="mb-4 flex flex-wrap gap-2">
        <a href="{{ route('admin.wisata.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Data</a>
        <a href="{{ route('admin.wisata.pdf') }}" class="btn btn-outline"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
    </div>

    <div class="overflow-x-auto">
        <table id="tabel-wisata" class="display w-full text-left">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID</th>
                    <th>Gambar</th>
                    <th>Nama Wisata</th>
                    <th>Lokasi</th>
                    <th>Harga Tiket</th>
                    <th>Jam Operasional</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach ($wisatas as $w)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $w->id_wisata }}</td>
                    <td>
                        @if ($w->gambar_url)
                            <img src="{{ $w->gambar_url }}" alt="{{ $w->nama_wisata }}" class="h-12 w-16 rounded-md object-cover">
                        @else
                            <div class="h-12 w-16 rounded-md bg-laut-100"></div>
                        @endif
                    </td>
                    <td class="font-semibold">{{ $w->nama_wisata }}</td>
                    <td>{{ $w->lokasi }}</td>
                    <td data-order="{{ $w->harga_tiket }}">{{ $w->harga_format }}</td>
                    <td>{{ $w->jam_operasional }}</td>
                    <td class="whitespace-nowrap">
                        <div class="flex gap-1">
                            <a href="{{ route('admin.wisata.edit', $w) }}" class="btn btn-outline btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.wisata.destroy', $w) }}" method="POST"
                                onsubmit="return confirm('Hapus data {{ addslashes($w->nama_wisata) }}?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('#tabel-wisata').DataTable({
        columnDefs: [{ orderable: false, targets: [2, 7] }],
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
            infoEmpty: 'Belum ada data',
            zeroRecords: 'Data tidak ditemukan',
            emptyTable: 'Belum ada data wisata. Klik "Tambah Data" untuk memulai.',
            paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
        }
    });
</script>
@endpush