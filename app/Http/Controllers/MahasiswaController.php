<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MahasiswaController extends Controller
{
    // Menampilkan semua data mahasiswa
    public function index()
    {
        $mahasiswas = Mahasiswa::latest()->get();
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    // Menampilkan form tambah mahasiswa
    public function create()
    {
        return view('mahasiswa.create');
    }

    // Menyimpan data mahasiswa baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|unique:mahasiswas|max:20',
            'nama_lengkap' => 'required|max:255',
            'username' => 'required|unique:mahasiswas|max:50',
            'email_akademik' => 'required|email|unique:mahasiswas',
            'program_studi' => 'required|max:100',
            'kelas' => 'required|max:10',
            'wali_mahasiswa' => 'required|max:255',
            'jalur_usm' => 'required|max:50',
            'tanggal_masuk' => 'required|date',
            'angkatan' => 'required|integer',
            'status_akhir' => 'required|max:20',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('mahasiswa', 'public');
        }

        Mahasiswa::create($validated);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    // Menampilkan detail mahasiswa
    public function show(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    // Menampilkan form edit mahasiswa
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    // Mengupdate data mahasiswa
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'nim' => 'required|max:20|unique:mahasiswas,nim,' . $mahasiswa->id,
            'nama_lengkap' => 'required|max:255',
            'username' => 'required|max:50|unique:mahasiswas,username,' . $mahasiswa->id,
            'email_akademik' => 'required|email|unique:mahasiswas,email_akademik,' . $mahasiswa->id,
            'program_studi' => 'required|max:100',
            'kelas' => 'required|max:10',
            'wali_mahasiswa' => 'required|max:255',
            'jalur_usm' => 'required|max:50',
            'tanggal_masuk' => 'required|date',
            'angkatan' => 'required|integer',
            'status_akhir' => 'required|max:20',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($mahasiswa->foto) {
                Storage::disk('public')->delete($mahasiswa->foto);
            }
            $validated['foto'] = $request->file('foto')->store('mahasiswa', 'public');
        }

        $mahasiswa->update($validated);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diupdate!');
    }

    // Menghapus data mahasiswa
    public function destroy(Mahasiswa $mahasiswa)
    {
        if ($mahasiswa->foto) {
            Storage::disk('public')->delete($mahasiswa->foto);
        }
        
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus!');
    }
}