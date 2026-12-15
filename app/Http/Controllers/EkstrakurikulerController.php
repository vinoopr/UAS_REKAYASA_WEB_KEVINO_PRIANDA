<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EkstrakurikulerController extends Controller
{
    public function landing()
    {
        return view('landing', ['kegiatans' => Ekstrakurikuler::orderBy('id_kegiatan')->get()]);
    }

    public function index()
    {
        return view('ekskul.index', ['kegiatans' => Ekstrakurikuler::orderBy('id_kegiatan')->get()]);
    }

    public function create()
    {
        return view('ekskul.create', ['ekskul' => new Ekstrakurikuler]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $path = $request->file('gambar')->store('ekskul', 'public');
        $data['gambar'] = $path;
        try {
            Ekstrakurikuler::create($data);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($path);
            throw $e;
        }

        return redirect()->route('ekskul.index')->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function show(Ekstrakurikuler $ekskul)
    {
        return view('ekskul.show', compact('ekskul'));
    }

    public function edit(Ekstrakurikuler $ekskul)
    {
        return view('ekskul.edit', compact('ekskul'));
    }

    public function update(Request $request, Ekstrakurikuler $ekskul)
    {
        $data = $this->validated($request, $ekskul);
        unset($data['gambar']);
        $oldImage = $ekskul->gambar;
        $newImage = null;
        if ($request->hasFile('gambar')) {
            $newImage = $request->file('gambar')->store('ekskul', 'public');
            $data['gambar'] = $newImage;
        }
        try {
            $ekskul->update($data);
        } catch (\Throwable $e) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }
            throw $e;
        }
        if ($newImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('ekskul.index')->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Ekstrakurikuler $ekskul)
    {
        $image = $ekskul->gambar;
        $ekskul->delete();
        Storage::disk('public')->delete($image);

        return redirect()->route('ekskul.index')->with('success', 'Kegiatan berhasil dihapus.');
    }

    public function exportPdf()
    {
        $kegiatans = Ekstrakurikuler::orderBy('id_kegiatan')->get();

        return Pdf::loadView('ekskul.pdf', compact('kegiatans'))
            ->setPaper('a4', 'landscape')->download('laporan-kegiatan-ekstrakurikuler.pdf');
    }

    private function validated(Request $request, ?Ekstrakurikuler $ekskul = null): array
    {
        $unique = Rule::unique('ekstrakurikulers', 'id_kegiatan');
        if ($ekskul) {
            $unique->ignore($ekskul->getKey(), 'id_kegiatan');
        }

        return $request->validate([
            'id_kegiatan' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9_-]+$/', $unique],
            'gambar' => [$ekskul ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'hari' => ['required', Rule::in(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'])],
            'waktu' => ['required', 'string', 'max:255'],
            'pembina' => ['required', 'string', 'max:255'],
        ], [
            'required' => ':attribute wajib diisi.', 'unique' => 'ID kegiatan sudah digunakan.',
            'id_kegiatan.regex' => 'ID hanya boleh berisi huruf, angka, tanda - dan _.',
            'image' => 'File harus berupa gambar.', 'mimes' => 'Gunakan gambar JPG, JPEG, atau PNG.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.', 'max.string' => ':attribute terlalu panjang (maksimal :max karakter).',
            'in' => 'Pilihan :attribute tidak valid.',
        ], ['id_kegiatan' => 'ID kegiatan', 'nama_kegiatan' => 'Nama kegiatan', 'gambar' => 'Gambar', 'hari' => 'Hari', 'waktu' => 'Waktu', 'pembina' => 'Pembina']);
    }
}
