@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-person-badge-fill"></i> Detail Profil Mahasiswa</h4>
                <div>
                    <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-light btn-sm">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Kolom Kiri: Informasi -->
                    <div class="col-md-8">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <td width="35%" class="fw-bold bg-light">Status Akhir</td>
                                    <td>
                                        <span class="badge bg-{{ $mahasiswa->status_akhir == 'Aktif' ? 'success' : 'danger' }} fs-6">
                                            {{ $mahasiswa->status_akhir }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold bg-light">Angkatan</td>
                                    <td>{{ $mahasiswa->angkatan }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold bg-light">Tanggal Masuk / Inagurasi</td>
                                    <td>{{ $mahasiswa->tanggal_masuk->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold bg-light">NIM</td>
                                    <td>{{ $mahasiswa->nim }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold bg-light">User Name</td>
                                    <td>{{ $mahasiswa->username }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold bg-light">Email Akademik</td>
                                    <td>{{ $mahasiswa->email_akademik }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold bg-light">Program Studi</td>
                                    <td>{{ $mahasiswa->program_studi }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold bg-light">Kelas</td>
                                    <td>{{ $mahasiswa->kelas }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold bg-light">Wali Mahasiswa</td>
                                    <td>{{ $mahasiswa->wali_mahasiswa }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold bg-light">Jalur Usm</td>
                                    <td>{{ $mahasiswa->jalur_usm }}</td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="mt-3">
                            <h5 class="fw-bold">Nama Lengkap:</h5>
                            <p class="fs-5">{{ $mahasiswa->nama_lengkap }}</p>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Foto -->
                    <div class="col-md-4 text-center">
                        @if($mahasiswa->foto)
                        <img src="{{ asset('storage/' . $mahasiswa->foto) }}" 
                             alt="Foto {{ $mahasiswa->nama_lengkap }}" 
                             class="foto-mahasiswa img-fluid">
                        @else
                        <img src="https://via.placeholder.com/300x400?text=No+Photo" 
                             alt="No Photo" 
                             class="foto-mahasiswa img-fluid">
                        @endif
                        <p class="mt-3 text-muted">
                            <small>
                                <i class="bi bi-calendar3"></i> 
                                Dibuat: {{ $mahasiswa->created_at->format('d M Y H:i') }}<br>
                                <i class="bi bi-clock-history"></i> 
                                Update: {{ $mahasiswa->updated_at->format('d M Y H:i') }}
                            </small>
                        </p>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between">
                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                    </a>
                    <div>
                        <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Edit Data
                        </a>
                        <form action="{{ route('mahasiswa.destroy', $mahasiswa->id) }}" method="POST" class="d-inline" 
                              onsubmit="return confirm('Yakin ingin menghapus data mahasiswa ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Hapus Data
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection