@extends('layouts.app')

@section('title', 'Daftar - ViYu Art Project')
@section('pageClass', 'page-daftar')

@section('content')
    <section class="hero-banner reveal">
        <div class="hero-overlay"></div>
        <div class="container hero-banner-inner text-center text-white">
            <span class="hero-label">Pendaftaran Anggota Baru</span>
            <h1>"Mari bergabung dan kembangkan bakat seni bersama ViYu Art Project."</h1>
            <nav aria-label="breadcrumb" class="hero-breadcrumb mt-3">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Daftar</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="section section-info reveal">
        <div class="container">
            <div class="card-grid">
                <div class="card text-center">
                    <h5>📅 Periode Pendaftaran</h5>
                    <p class="mb-0">01 Juli 2026 — 31 Agustus 2026</p>
                </div>
                <div class="card text-center">
                    <h5>📍 Lokasi Latihan</h5>
                    <p class="mb-0">Studio ViYu, Jl. Seni No.10, Kota</p>
                </div>
                <div class="card text-center">
                    <h5>💰 Biaya</h5>
                    <p class="mb-0">Pendaftaran: Rp50.000 • SPP: Rp150.000/bln</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-form reveal">
        <div class="container">
            <div class="card" style="border-radius:20px; padding:1.5rem 2rem;">
                <h2 class="mb-3">Formulir Pendaftaran</h2>
                <form method="POST" action="{{ route('register.submit') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-grid">
                        <div class="form-field">
                            <label>Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                            @error('name')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-field">
                            <label>Jenis Kelamin</label>
                            <select name="gender" class="form-control" required>
                                <option value="">Pilih</option>
                                <option value="L" {{ old('gender')=='L' ? 'selected':'' }}>Laki-laki</option>
                                <option value="P" {{ old('gender')=='P' ? 'selected':'' }}>Perempuan</option>
                            </select>
                            @error('gender')<div class="field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-field">
                            <label>Tempat Lahir</label>
                            <input type="text" name="birth_place" value="{{ old('birth_place') }}" class="form-control" required>
                            @error('birth_place')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-field">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="birth_date" value="{{ old('birth_date') }}" class="form-control" required>
                            @error('birth_date')<div class="field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-field" style="grid-column: 1 / -1;">
                            <label>Alamat</label>
                            <textarea name="address" class="form-control" rows="3" required>{{ old('address') }}</textarea>
                            @error('address')<div class="field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-field">
                            <label>No. HP / WhatsApp</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" required>
                            @error('phone')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-field">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                            @error('email')<div class="field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-field">
                            <label>Asal Sekolah / Pekerjaan</label>
                            <input type="text" name="school_work" value="{{ old('school_work') }}" class="form-control">
                            @error('school_work')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-field">
                            <label>Pilihan Bidang Seni</label>
                            <select name="field" class="form-control" required>
                                <option value="">Pilih Bidang</option>
                                <option value="Tari Tradisional">Tari Tradisional</option>
                                <option value="Tari Kreasi">Tari Kreasi</option>
                                <option value="Tari Modern">Tari Modern</option>
                                <option value="Tari Kontemporer">Tari Kontemporer</option>
                                <option value="Film">Film</option>
                                <option value="Teater">Teater</option>
                                <option value="Pantomim">Pantomim</option>
                            </select>
                            @error('field')<div class="field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-field" style="grid-column: 1 / -1;">
                            <label>Alasan Bergabung</label>
                            <textarea name="reason" class="form-control" rows="3">{{ old('reason') }}</textarea>
                            @error('reason')<div class="field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-field">
                            <label>Upload Foto (JPG/PNG)</label>
                            <input type="file" name="photo" accept="image/*" class="form-control">
                            @error('photo')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-field">
                            <label class="d-block">&nbsp;</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="terms" id="terms" {{ old('terms') ? 'checked' : '' }} required>
                                <label class="form-check-label" for="terms">Saya menyatakan bahwa data yang saya isi sudah benar.</label>
                            </div>
                            @error('terms')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-center">
                        <button class="btn btn-cta-primary px-5 py-2" type="submit">Daftar Sekarang</button>
                    </div>
                </form>
            </div>

            <div class="cta-section mt-4 reveal">
                <div class="cta-card about-cta text-center">
                    <div>
                        <h2>Jangan Lewatkan Kesempatan Ini!</h2>
                        <p>Hubungi kami untuk informasi lebih lanjut.</p>
                    </div>
                    <a href="mailto:info@viyuartproject.id" class="btn btn-light">Hubungi Kami</a>
                </div>
            </div>
        </div>
    </section>

@endsection