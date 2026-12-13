<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class WisataController extends Controller
{
    private function rules(bool $gambarWajib, ?Wisata $wisata = null): array
    {
        return [
            'id_wisata'       => [
                'required', 'integer', 'min:1', 'max:999999999',
                Rule::unique('wisata', 'id_wisata')->ignore($wisata?->id_wisata, 'id_wisata'),
            ],
            'nama_wisata'     => 'required|string|max:150',
            'lokasi'          => 'required|string|max:150',
            'harga_tiket'     => 'required|integer|min:0|max:100000000',
            'jam_operasional' => 'required|string|max:100',
            'deskripsi'       => 'nullable|string|max:2000',
            'gambar'          => ($gambarWajib ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'id_wisata.required'       => 'ID wisata wajib diisi.',
            'id_wisata.integer'        => 'ID wisata harus berupa angka.',
            'id_wisata.min'            => 'ID wisata minimal 1.',
            'id_wisata.max'            => 'ID wisata terlalu besar.',
            'id_wisata.unique'         => 'ID wisata sudah dipakai, gunakan ID lain.',
            'nama_wisata.required'     => 'Nama wisata wajib diisi.',
            'lokasi.required'          => 'Lokasi wajib diisi.',
            'harga_tiket.required'     => 'Harga tiket wajib diisi (isi 0 jika gratis).',
            'harga_tiket.integer'      => 'Harga tiket harus berupa angka.',
            'harga_tiket.min'          => 'Harga tiket tidak boleh negatif.',
            'jam_operasional.required' => 'Jam operasional wajib diisi.',
            'gambar.required'          => 'Gambar wajib diunggah.',
            'gambar.image'             => 'File harus berupa gambar.',
            'gambar.mimes'             => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max'               => 'Ukuran gambar maksimal 2 MB.',
            'gambar.uploaded'          => 'Gambar gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
        ];
    }

    // Hapus titik/koma pemisah ribuan: "150.000" -> "150000"
    private function bersihkanHarga(Request $request): void
    {
        if ($request->has('harga_tiket')) {
            $request->merge([
                'harga_tiket' => preg_replace('/\D/', '', (string) $request->input('harga_tiket')),
            ]);
        }
    }

    public function index()
    {
        $wisatas = Wisata::orderBy('id_wisata')->get();
        return view('admin.wisata.index', compact('wisatas'));
    }

    public function create()
    {
        // Saran ID berikutnya (boleh diubah oleh pengguna)
        $idBerikut = ((int) Wisata::max('id_wisata')) + 1;

        return view('admin.wisata.create', compact('idBerikut'));
    }

    public function store(Request $request)
    {
        $this->bersihkanHarga($request);

        $data = $request->validate($this->rules(true), $this->messages());
        $data['gambar'] = $request->file('gambar')->store('wisata', 'public');

        Wisata::create($data);

        return redirect()->route('admin.wisata.index')
            ->with('success', 'Data wisata berhasil ditambahkan.');
    }

    public function show(Wisata $wisata)
    {
        return view('admin.wisata.show', compact('wisata'));
    }

    public function edit(Wisata $wisata)
    {
        return view('admin.wisata.edit', compact('wisata'));
    }

    public function update(Request $request, Wisata $wisata)
    {
        $this->bersihkanHarga($request);

        $data = $request->validate($this->rules(false, $wisata), $this->messages());

        if ($request->hasFile('gambar')) {
            if ($wisata->gambar) {
                Storage::disk('public')->delete($wisata->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('wisata', 'public');
        } else {
            unset($data['gambar']);
        }

        $wisata->update($data);

        return redirect()->route('admin.wisata.index')
            ->with('success', 'Data wisata berhasil diperbarui.');
    }

    public function destroy(Wisata $wisata)
    {
        if ($wisata->gambar) {
            Storage::disk('public')->delete($wisata->gambar);
        }
        $wisata->delete();

        return redirect()->route('admin.wisata.index')
            ->with('success', 'Data wisata berhasil dihapus.');
    }

    public function exportPdf()
    {
        $wisatas = Wisata::orderBy('id_wisata')->get();

        return Pdf::loadView('admin.wisata.pdf', compact('wisatas'))
            ->setPaper('a4', 'landscape')
            ->download('laporan-data-wisata-' . now()->format('Ymd-His') . '.pdf');
    }
}