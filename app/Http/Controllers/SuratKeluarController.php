<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratKeluarController extends Controller
{
    /**
     * Menampilkan daftar surat keluar
     */
    public function index(Request $request)
    {
        $q = $request->query('q');

        $table = (new SuratKeluar)->getTable();

        $suratKeluar = SuratKeluar::when($q, function($query, $q) use ($table) {
                $query->where("{$table}.no_surat", 'like', "%{$q}%")
                      ->orWhere("{$table}.tujuan", 'like', "%{$q}%")
                      ->orWhere("{$table}.perihal", 'like', "%{$q}%")
                      ->orWhere("{$table}.keterangan", 'like', "%{$q}%");
            })
            ->orderBy("{$table}.tanggal_surat", 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('surat_keluar.index', compact('suratKeluar', 'q'));
    }

    /**
     * Menampilkan form tambah surat
     */
    public function create()
    {
        return view('surat_keluar.create');
    }

    /**
     * Menyimpan data surat keluar
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_surat'       => 'required|string|max:100',
            'tujuan'         => 'required|string|max:150',
            'tanggal_surat'  => 'required|date',
            'perihal'        => 'required|string',
            'file'           => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'keterangan'     => 'nullable|string',
        ]);

        if ($request->hasFile('file')) {
            $validated['file'] = $request->file('file')
                ->store('surat_keluar', 'public');
        }

        SuratKeluar::create($validated);

        return redirect()->route('surat-keluar.index')
            ->with('success', 'Surat keluar berhasil ditambahkan');
    }

    /**
     * Menampilkan form edit
     */
    public function edit($id)
    {
        $suratKeluar = SuratKeluar::findOrFail($id);

        return view('surat_keluar.edit', compact('suratKeluar'));
    }

    /**
     * Mengupdate data surat keluar
     */
    public function update(Request $request, $id)
    {
        $suratKeluar = SuratKeluar::findOrFail($id);

        $validated = $request->validate([
            'no_surat'       => 'required|string|max:100',
            'tujuan'         => 'required|string|max:150',
            'tanggal_surat'  => 'required|date',
            'perihal'        => 'required|string',
            'file'           => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'keterangan'     => 'nullable|string',
        ]);

        if ($request->hasFile('file')) {
            // hapus file lama
            if ($suratKeluar->file && Storage::disk('public')->exists($suratKeluar->file)) {
                Storage::disk('public')->delete($suratKeluar->file);
            }

            $validated['file'] = $request->file('file')
                ->store('surat_keluar', 'public');
        }

        $suratKeluar->update($validated);

        return redirect()->route('surat-keluar.index')
            ->with('success', 'Surat keluar berhasil diperbarui');
    }

    /**
     * Menghapus surat keluar
     */
    public function destroy($id)
    {
        $suratKeluar = SuratKeluar::findOrFail($id);

        if ($suratKeluar->file && Storage::disk('public')->exists($suratKeluar->file)) {
            Storage::disk('public')->delete($suratKeluar->file);
        }

        $suratKeluar->delete();

        return redirect()->route('surat-keluar.index')
            ->with('success', 'Surat keluar berhasil dihapus');
    }
}
