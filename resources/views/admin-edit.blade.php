@extends('layouts.app')

@section('title', 'Edit Pendaftar - Viyu Art Project')
@section('pageClass', 'page-admin page-admin-edit')

@section('content')
    <div class="admin-dashboard">
        <div class="container py-4">
            <div class="admin-header">
                <div class="dashboard-welcome">
                    <h1>Edit Data Pendaftar</h1>
                    <p>Ubah detail pendaftar jika ada koreksi data atau foto baru.</p>
                </div>
                <div class="dashboard-actions">
                    <a href="{{ route('admin.dashboard') }}" class="button button-muted">Kembali ke Dashboard</a>
                </div>
            </div>

            <div class="card" style="border-radius:24px; padding:1.8rem; margin-top:1.5rem;">
                <form method="POST" action="{{ route('admin.pendaftar.update', $pendaftar) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-grid" style="grid-template-columns: repeat(2, minmax(0,1fr)); gap:1.5rem;">
                        <div class="form-field">
                            <label>Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $pendaftar->nama_lengkap) }}" class="form-control" required>
                            @error('name')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-field">
                            <label>Jenis Kelamin</label>
                            <select name="gender" class="form-control" required>
                                <option value="">Pilih</option>
                                <option value="L" {{ old('gender', $pendaftar->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('gender', $pendaftar->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('gender')<div class="field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-field">
                            <label>Tempat Lahir</label>
                            <input type="text" name="birth_place" value="{{ old('birth_place', $pendaftar->tempat_lahir) }}" class="form-control" required>
                            @error('birth_place')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-field">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="birth_date" value="{{ old('birth_date', $pendaftar->tanggal_lahir ? $pendaftar->tanggal_lahir->format('Y-m-d') : '') }}" class="form-control" required>
                            @error('birth_date')<div class="field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-field" style="grid-column: 1 / -1;">
                            <label>Alamat</label>
                            <textarea name="address" class="form-control" rows="3" required>{{ old('address', $pendaftar->alamat) }}</textarea>
                            @error('address')<div class="field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-field">
                            <label>No. HP / WhatsApp</label>
                            <input type="text" name="phone" value="{{ old('phone', $pendaftar->no_hp) }}" class="form-control" required>
                            @error('phone')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-field">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email', $pendaftar->email) }}" class="form-control" required>
                            @error('email')<div class="field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-field">
                            <label>Asal Sekolah / Pekerjaan</label>
                            <input type="text" name="school_work" value="{{ old('school_work', $pendaftar->sekolah_pekerjaan) }}" class="form-control">
                            @error('school_work')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-field">
                            <label>Pilihan Bidang Seni</label>
                            <select name="field" class="form-control" required>
                                <option value="">Pilih Bidang</option>
                                <option value="Tari Tradisional" {{ old('field', $pendaftar->bidang_seni) == 'Tari Tradisional' ? 'selected' : '' }}>Tari Tradisional</option>
                                <option value="Tari Kreasi" {{ old('field', $pendaftar->bidang_seni) == 'Tari Kreasi' ? 'selected' : '' }}>Tari Kreasi</option>
                                <option value="Tari Modern" {{ old('field', $pendaftar->bidang_seni) == 'Tari Modern' ? 'selected' : '' }}>Tari Modern</option>
                                <option value="Tari Kontemporer" {{ old('field', $pendaftar->bidang_seni) == 'Tari Kontemporer' ? 'selected' : '' }}>Tari Kontemporer</option>
                                <option value="Film" {{ old('field', $pendaftar->bidang_seni) == 'Film' ? 'selected' : '' }}>Film</option>
                                <option value="Teater" {{ old('field', $pendaftar->bidang_seni) == 'Teater' ? 'selected' : '' }}>Teater</option>
                                <option value="Pantomim" {{ old('field', $pendaftar->bidang_seni) == 'Pantomim' ? 'selected' : '' }}>Pantomim</option>
                            </select>
                            @error('field')<div class="field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-field" style="grid-column: 1 / -1;">
                            <label>Alasan Bergabung</label>
                            <textarea name="reason" class="form-control" rows="3">{{ old('reason', $pendaftar->alasan) }}</textarea>
                            @error('reason')<div class="field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-field">
                            <label>Foto Saat Ini</label>
                            @if($pendaftar->foto)
                                <img src="{{ asset('storage/' . $pendaftar->foto) }}" alt="Foto pendaftar" style="width:100%; max-width:220px; aspect-ratio:4/3; object-fit:cover; border-radius:16px;">
                            @else
                                <div style="padding:1rem; background:#f8fafc; border-radius:14px; color:#61748b;">Tidak ada foto</div>
                            @endif
                        </div>
                        <div class="form-field">
                            <label>Ganti Foto</label>
                            <input type="file" name="photo" accept="image/*" class="form-control">
                            @error('photo')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-3 flex-wrap">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection