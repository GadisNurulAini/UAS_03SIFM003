<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Wisata</title>
    <style>
        body { 
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px; 
            color: #0f2a43;
        }
        .kop { 
            border-bottom: 3px solid #0369a1; 
            padding-bottom: 8px; 
            margin-bottom: 14px;
        }
        .kop h1 { 
            margin: 0;
            font-size: 18px;
            color: #03396c;
        }
        .kop p  {
            margin: 2px 0 0;
            color: #55708a;
        }
        table { 
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #0369a1;
            color: #fff;
            padding: 6px;
            text-align: left;
        }
        td {
            padding: 6px;
            border-bottom: 1px solid #bae6fd;
            vertical-align: middle;
        }
        tr:nth-child(even) td {
            background: #f0f9ff;
        }
        .gbr {
            width: 60px;
            height: 45px;
        }
        .kanan {
            text-align: right;
        }
        .foot {
            margin-top: 14px;
            color: #55708a;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="kop">
        <h1>Laporan Data Wisata</h1>
        <p>{{ config('app.name') }} &middot; Dicetak pada {{ now()->format('d-m-Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID</th>
                <th>Gambar</th>
                <th>Nama Wisata</th>
                <th>Lokasi</th>
                <th class="kanan">Harga Tiket</th>
                <th>Jam Operasional</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($wisatas as $w)
            @php
                $src = null;
                if ($w->gambar && file_exists(storage_path('app/public/' . $w->gambar))) {
                    $path = storage_path('app/public/' . $w->gambar);
                    $src = 'data:' . mime_content_type($path) . ';base64,' . base64_encode(file_get_contents($path));
                }
            @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $w->id_wisata }}</td>
                <td>@if ($src)<img class="gbr" src="{{ $src }}">@else - @endif</td>
                <td>{{ $w->nama_wisata }}</td>
                <td>{{ $w->lokasi }}</td>
                <td class="kanan">{{ $w->harga_format }}</td>
                <td>{{ $w->jam_operasional }}</td>
            </tr>
        @empty
            <tr><td colspan="7" style="text-align:center">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>

    <p class="foot">Total data: {{ $wisatas->count() }}</p>
</body>
</html>