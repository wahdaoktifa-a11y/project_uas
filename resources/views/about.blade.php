@extends('layouts.app')

@section('title', 'Tentang - Viyou Art Project')
@section('pageClass', 'page-about')

@section('content')
    <section class="hero-banner reveal" style="background-image: url('{{ asset('images/gambar 1.jpeg') }}'); background-size: cover; background-position: center;">
        <div class="hero-overlay"></div>
        <div class="container hero-banner-inner text-center text-white">
            <span class="hero-label">Tentang ViYu Art Project</span>
            <h1>Berkarya • Berkreativitas • Mengembangkan Talenta Seni</h1>
            <nav aria-label="breadcrumb" class="hero-breadcrumb mt-4">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tentang</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="section section-about reveal">
        <div class="container">
            <div class="about-grid">
                <div class="about-image" style="background-image: url('{{ asset('images/gambar 2.jpeg') }}');"></div>
                <div class="about-copy">
                    <span class="section-tag section-tag-gold">Tentang Kami</span>
                    <h2>Mengenal ViYu Art Project</h2>
                    <p>ViYu Art Project adalah komunitas seni yang menjadi wadah bagi anak-anak, remaja, dan masyarakat</p>
                    <p>umum untuk belajar, berkarya, serta mengembangkan potensi di bidang seni. Kami percaya bahwa seni</p> 
                    <p>adalah ruang untuk berekspresi, berkolaborasi, dan membangun karakter melalui berbagai kegiatan kreatif.</p>
                </div>
            </div>
        </div>
    </section>

    
                

    <section class="section section-activities reveal">
        <div class="container">
            <div class="activity-row mt-5">
                <div class="activity-photo activity-photo-1"></div>
                <div class="activity-copy">
                <p><span class="section-tag section-tag-gold">Latihan Rutin</span></p>
                    <h3>Latihan Rutin</h3>
                    <p>Setiap minggu, anggota ViYu Art Project berlatih bersama untuk mengasah teknik, membangun kekompakan, dan menyiapkan penampilan panggung yang menginspirasi.</p>
                </div>
            </div>
            <div class="activity-row reverse-row mt-5">
                <div class="activity-copy">
                    <span class="section-tag section-tag-gold">Pentas Seni</span>
                    <h3>Pentas Seni</h3>
                    <p>Kami tampil di berbagai acara lokal dan komunitas untuk memberikan pengalaman panggung yang nyata, sekaligus memperkenalkan karya anggotanya kepada publik.</p>
                </div>
                <div class="activity-photo activity-photo-4"></div>
            </div>
            <div class="activity-row mt-5">
                <div class="activity-photo activity-photo-3" style="background-image: url('{{ asset('images/workshop.jpeg') }}'); background-size: cover; background-position: center;"></div>
                <div class="activity-copy">
                    <span class="section-tag section-tag-gold">Workshop & Kolaborasi</span>
                    <h3>Workshop dan Kolaborasi</h3>
                    <p>Kami membuka ruang kolaborasi dengan pelaku seni lain serta menyelenggarakan workshop untuk memperluas wawasan dan teknik kreasi anggota.</p>
                </div>
            </div>
        </div>
    </section>


    
@endsection
