@extends('layouts.app')

@section('title', 'Home - Viyu Art Project')
@section('pageClass', 'page-home')

@section('content')
    <section id="hero" class="hero-banner reveal">
        <div class="hero-panel">
            <div class="hero-label">VIYU ART PROJECT</div>
            <h1>VIYU ART PROJECT</h1>
            <p>"ViyU Art Project menghadirkan ruang berkarya dan tampil untuk tari, film, teater, dan pantomim dengan pendekatan profesional dan penuh semangat".</p>
        </div>
        <div class="hero-image-card" style="background-image: url('{{ asset('images/home.jpeg') }}');">
            <div class="hero-image-label">Kegiatan Seni</div>
        </div>
    </section>

    <section id="program" class="section section-program reveal">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag">Program Kami</span>
                <h2>Program Seni yang Kami Hadirkan</h2>
                <div class="section-decor"></div>
            </div>
            <div class="program-grid">
                <article class="program-pill">
                    <h3>Tari</h3>
                </article>
                <article class="program-pill">
                    <h3>Film</h3>
                </article>
                <article class="program-pill">
                    <h3>Teater</h3>
                </article>
                <article class="program-pill">
                    <h3>Pantomim</h3>
                </article>
            </div>
        </div>
    </section>

    <section id="activities" class="section section-activities reveal">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag">Kegiatan Kami</span>
                <h2>Kegiatan Seni dan Pengembangan yang Kami Jalankan</h2>
                <div class="section-decor"></div>
            </div>
            <div class="program-grid">
                <article class="program-pill">
                    <h3>Latihan Rutin</h3>
                    <p>Latihan mingguan untuk mengasah teknik, kekompakan, dan kreativitas.</p>
                </article>
                <article class="program-pill">
                    <h3>Pementasan</h3>
                    <p>Pentas seni reguler di panggung lokal dan acara komunitas.</p>
                </article>
                <article class="program-pill">
                    <h3>Workshop</h3>
                    <p>Workshop khusus untuk tari, teater, film, dan ekspresi artistik.</p>
                </article>
                <article class="program-pill">
                    <h3>Kolaborasi Kreatif</h3>
                    <p>Kolaborasi dengan komunitas dan performa bersama tim seni lainnya.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section section-cta reveal">
        <div class="container">
            <div class="cta-card">
                <div>
                    <span class="section-tag section-tag-light">Bergabunglah Bersama Kami</span>
                    <h2>Bergabunglah bersama kami dan kembangkan kreativitas Anda.</h2>
                    <p>Jadilah bagian dari komunitas seni yang kreatif, inspiratif, dan penuh semangat untuk terus berkembang.</p>
                    <a href="{{ route('register.form') }}" class="btn btn-cta-secondary mt-4">Daftar Bergabung</a>
                </div>
            </div>
        </div>
    </section>
@endsection
