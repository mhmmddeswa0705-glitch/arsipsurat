<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratMasukController extends Controller
{
    /**
     * Menampilkan daftar surat masuk
     */
    public function index(Request $request)
    {
        $q = $request->query('q');

        $suratMasuk = SuratMasuk::when($q, function($query, $q) {
                $query->where('no_surat', 'like', "%{$q}%")
                      ->orWhere('pengirim', 'like', "%{$q}%")
                      ->orWhere('perihal', 'like', "%{$q}%")
                      ->orWhere('keterangan', 'like', "%{$q}%");
            })
            ->orderBy('tanggal_terima', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('surat_masuk.index', compact('suratMasuk', 'q'));
    }

    /**
     * Menampilkan form tambah surat masuk
     */
    public function create()
    {
        return view('surat_masuk.create');
    }

    /**
     * Menyimpan data surat masuk
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_surat'        => 'required|string|max:100',
            'pengirim'        => 'required|string|max:150',
            'tanggal_surat'   => 'required|date',
            'tanggal_terima'  => 'required|date',
            'perihal'         => 'required|string',
            'file'            => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'keterangan'      => 'nullable|string',
        ]);

        if ($request->hasFile('file')) {
            $validated['file'] = $request->file('file')
                ->store('surat_masuk', 'public');
        }

        SuratMasuk::create($validated);

        return redirect()->route('surat-masuk.index')
            ->with('success', 'Surat masuk berhasil ditambahkan');
    }

    /**
     * Menampilkan form edit surat masuk
     */
    public function edit($id)
    {
        $suratMasuk = SuratMasuk::findOrFail($id);

        return view('surat_masuk.edit', compact('suratMasuk'));
    }

    /**
     * Mengupdate data surat masuk
     */
    public function update(Request $request, $id)
    {
        $suratMasuk = SuratMasuk::findOrFail($id);

        $validated = $request->validate([
            'no_surat'        => 'required|string|max:100',
            'pengirim'        => 'required|string|max:150',
            'tanggal_surat'   => 'required|date',
            'tanggal_terima'  => 'required|date',
            'perihal'         => 'required|string',
            'file'            => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'keterangan'      => 'nullable|string',
        ]);

        if ($request->hasFile('file')) {
            // hapus file lama jika ada
            if ($suratMasuk->file && Storage::disk('public')->exists($suratMasuk->file)) {
                Storage::disk('public')->delete($suratMasuk->file);
            }

            $validated['file'] = $request->file('file')
                ->store('surat_masuk', 'public');
        }

        $suratMasuk->update($validated);

        return redirect()->route('surat-masuk.index')
            ->with('success', 'Surat masuk berhasil diperbarui');
    }

    /**
     * Menghapus surat masuk
     */
    public function destroy($id)
    {
        $suratMasuk = SuratMasuk::findOrFail($id);

        if ($suratMasuk->file && Storage::disk('public')->exists($suratMasuk->file)) {
            Storage::disk('public')->delete($suratMasuk->file);
        }

        $suratMasuk->delete();

        return redirect()->route('surat-masuk.index')
            ->with('success', 'Surat masuk berhasil dihapus');
    }
}
