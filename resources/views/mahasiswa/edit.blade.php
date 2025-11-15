@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Data Mahasiswa</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <!-- Kolom Kiri -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nim" class="form-label">NIM <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nim') is-invalid @enderror" 
                                       id="nim" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" required>
                                @error('nim')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror" 
                                       id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $mahasiswa->nama_lengkap) }}" required>
                                @error('nama_lengkap')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('username') is-invalid @enderror" 
                                       id="username" name="username" value="{{ old('username', $mahasiswa->username) }}" required>
                                @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email_akademik" class="form-label">Email Akademik <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email_akademik') is-invalid @enderror" 
                                       id="email_akademik" name="email_akademik" value="{{ old('email_akademik', $mahasiswa->email_akademik) }}" required>
                                @error('email_akademik')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="program_studi" class="form-label">Program Studi <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('program_studi') is-invalid @enderror" 
                                       id="program_studi" name="program_studi" value="{{ old('program_studi', $mahasiswa->program_studi) }}" required>
                                @error('program_studi')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="kelas" class="form-label">Kelas <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('kelas') is-invalid @enderror" 
                                       id="kelas" name="kelas" value="{{ old('kelas', $mahasiswa->kelas) }}" required>
                                @error('kelas')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Kolom Kanan -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="wali_mahasiswa" class="form-label">Wali Mahasiswa <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('wali_mahasiswa') is-invalid @enderror" 
                                       id="wali_mahasiswa" name="wali_mahasiswa" value="{{ old('wali_mahasiswa', $mahasiswa->wali_mahasiswa) }}" required>
                                @error('wali_mahasiswa')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="jalur_usm" class="form-label">Jalur USM <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('jalur_usm') is-invalid @enderror" 
                                       id="jalur_usm" name="jalur_usm" value="{{ old('jalur_usm', $mahasiswa->jalur_usm) }}" required>
                                @error('jalur_usm')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="tanggal_masuk" class="form-label">Tanggal Masuk / Inagurasi <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_masuk') is-invalid @enderror" 
                                       id="tanggal_masuk" name="tanggal_masuk" value="{{ old('tanggal_masuk', $mahasiswa->tanggal_masuk->format('Y-m-d')) }}" required>
                                @error('tanggal_masuk')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="angkatan" class="form-label">Angkatan <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('angkatan') is-invalid @enderror" 
                                       id="angkatan" name="angkatan" value="{{ old('angkatan', $mahasiswa->angkatan) }}" required>
                                @error('angkatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="status_akhir" class="form-label">Status Akhir <span class="text-danger">*</span></label>
                                <select class="form-select @error('status_akhir') is-invalid @enderror" 
                                        id="status_akhir" name="status_akhir" required>
                                    <option value="">Pilih Status</option>
                                    <option value="Aktif" {{ old('status_akhir', $mahasiswa->status_akhir) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="Cuti" {{ old('status_akhir', $mahasiswa->status_akhir) == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                                    <option value="Lulus" {{ old('status_akhir', $mahasiswa->status_akhir) == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                                    <option value="Non-Aktif" {{ old('status_akhir', $mahasiswa->status_akhir) == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                                </select>
                                @error('status_akhir')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="foto" class="form-label">Foto Mahasiswa</label>
                                @if($mahasiswa->foto)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $mahasiswa->foto) }}" alt="Foto Saat Ini" style="max-width: 150px;" class="rounded">
                                    <p class="text-muted"><small>Foto saat ini</small></p>
                                </div>
                                @endif
                                <input type="file" class="form-control @error('foto') is-invalid @enderror" 
                                       id="foto" name="foto" accept="image/*" onchange="previewImage(event)">
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah foto</small>
                                @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="mt-2">
                                    <img id="preview" src="" alt="Preview" style="max-width: 200px; display: none;" class="rounded">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save"></i> Update Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewImage(event) {
    const preview = document.getElementById('preview');
    const file = event.target.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
}
</script>
@endpush