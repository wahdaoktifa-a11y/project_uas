<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Viyu Art Project')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-..." crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            font-family: 'Poppins', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color-scheme: light;
            background: #eef4ff;
            color: #0f172a;
            scroll-behavior: smooth;
        }
        * { box-sizing: border-box; }
        body { margin: 0; line-height: 1.65; background-image: radial-gradient(circle at 10% 10%, rgba(59, 130, 246, 0.16), transparent 24%), radial-gradient(circle at 90% 25%, rgba(14, 165, 233, 0.12), transparent 20%), radial-gradient(circle at 80% 90%, rgba(96, 165, 250, 0.08), transparent 28%); background-color: #eef4ff; }
        body, input, button, textarea { font: inherit; }
        a { color: #1d4ed8; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .site-header { background: transparent; border-bottom: none; padding: 1rem 1.5rem; position: fixed; inset: 0 0 auto 0; height: 80px; z-index: 100; transition: background .35s ease, box-shadow .35s ease, border .35s ease; }
        .site-header.scrolled { background: rgba(255,255,255,0.96); border-bottom: 1px solid rgba(148,163,184,0.18); box-shadow: 0 20px 50px rgba(15,79,168,0.12); }
        .site-header-inner { display: flex; align-items: center; justify-content: space-between; gap: 1rem; max-width: 1120px; margin: 0 auto; }
        .site-header .brand { font-weight: 800; font-size: 1.35rem; letter-spacing: 0.24em; color: #ffffff; text-transform: uppercase; }
        .site-header.scrolled .brand { color: #0f4fa8; }
        .site-nav { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 0.75rem; }
        .site-nav a { display: inline-flex; align-items: center; justify-content: center; padding: 0.75rem 1rem; border-radius: 999px; background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.22); color: #ffffff; font-weight: 600; position: relative; overflow: hidden; transition: transform .18s ease, background .18s ease, color .18s ease, box-shadow .18s ease, border .18s ease; }
        .site-nav a::after { content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 3px; background: transparent; transition: background .25s ease; }
        .site-nav a.active { color: #f4c542; }
        .site-nav a.active::after { background: #f4c542; }
        .site-nav a:hover { transform: translateY(-1px); background: rgba(255,255,255,0.94); color: #0f4fa8; box-shadow: 0 16px 30px rgba(30, 64, 175, 0.12); }
        .site-header.scrolled .site-nav a { background: rgba(255,255,255,0.92); border: 1px solid rgba(59,130,246,0.18); color: #1e40af; }
        .site-main { max-width: 1120px; margin: 0 auto; padding: 6rem 1.5rem 2.5rem; }
        .card-grid { display: grid; gap: 1.5rem; grid-template-columns: repeat(auto-fit,minmax(220px,1fr)); }
        .card { background: white; border: 1px solid #ece5d9; padding: 1.4rem; border-radius: 18px; box-shadow: 0 12px 30px rgba(0,0,0,0.05); }
        .page-home .hero-banner {
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(320px, 1fr);
            gap: 2rem;
            align-items: center;
            min-height: calc(100vh - 120px);
            margin-bottom: 3rem;
        }
        .page-home .hero-panel {
            background: #ffffff;
            border-radius: 32px;
            padding: 3rem;
            box-shadow: 0 30px 80px rgba(15,79,168,0.12);
            border: 1px solid rgba(15,79,168,0.12);
        }
        .page-home .hero-label {
            display: inline-flex;
            margin-bottom: 1.5rem;
            letter-spacing: 0.18em;
            font-size: 0.9rem;
            font-weight: 700;
            color: #0f4fa8;
            text-transform: uppercase;
        }
        .page-home .hero-banner h1 {
            margin: 0;
            font-size: clamp(3rem, 5vw, 4.8rem);
            line-height: 1.02;
            color: #0f172a;
            letter-spacing: 0.12em;
        }
        .page-home .hero-copy {
            margin-top: 1.75rem;
            max-width: 42rem;
            color: #475569;
            font-size: 1.05rem;
            line-height: 1.85;
        }
        .page-home .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 2.5rem;
        }
        .page-home .btn-primary-hero,
        .page-home .btn-gallery-primary,
        .page-home .btn-cta-secondary,
        .page-home .btn-outline-hero {
            border-radius: 999px;
            padding: 1rem 1.8rem;
            font-weight: 700;
            transition: transform .25s ease, box-shadow .25s ease, background .25s ease, color .25s ease;
        }
        .page-home .btn-primary-hero {
            background: #0f4fa8;
            color: #ffffff;
            border: 1px solid transparent;
        }
        .page-home .btn-primary-hero:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 40px rgba(15,79,168,0.18);
        }
        .page-home .btn-outline-hero {
            background: transparent;
            color: #0f4fa8;
            border: 1px solid rgba(15,79,168,0.32);
        }
        .page-home .btn-outline-hero:hover {
            background: rgba(15,79,168,0.08);
        }
        .page-home .hero-image-card {
            min-height: 520px;
            border-radius: 32px;
            background: url('https://images.unsplash.com/photo-1515169067865-5387ec356754?auto=format&fit=crop&w=1200&q=80') center/cover no-repeat;
            box-shadow: 0 32px 90px rgba(15,79,168,0.16);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: flex-end;
        }
        .page-home .hero-image-label {
            width: 100%;
            padding: 1.5rem 1.75rem;
            background: rgba(15,79,168,0.82);
            color: #ffffff;
            font-weight: 700;
            letter-spacing: 0.08em;
        }
        .page-home .gallery-card {
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 32px 80px rgba(15,79,168,0.14);
            margin: 0 auto;
            max-width: 1120px;
        }
        .page-home .gallery-image {
            min-height: 480px;
            background: url('https://images.unsplash.com/photo-1500534623283-312aade485b7?auto=format&fit=crop&w=1400&q=80') center/cover no-repeat;
        }
        .page-home .program-grid {
            display: grid;
            gap: 1.25rem;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
        .page-home .program-pill {
            display: grid;
            place-items: center;
            min-height: 140px;
            border-radius: 22px;
            background: #ffffff;
            border: 1px solid rgba(15,79,168,0.12);
            box-shadow: 0 18px 40px rgba(15,79,168,0.08);
            padding: 1.5rem;
            transition: transform .25s ease, box-shadow .25s ease;
        }
        .page-home .program-pill:hover {
            transform: translateY(-4px);
            box-shadow: 0 24px 50px rgba(15,79,168,0.14);
        }
        .page-home .program-pill h3 {
            margin: 0;
            color: #0f172a;
            font-size: 1.1rem;
            letter-spacing: 0.06em;
        }
        .page-home .gallery-card {
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 32px 80px rgba(15,79,168,0.14);
            margin: 0 auto;
            max-width: 1120px;
        }
        .page-home .gallery-image {
            min-height: 480px;
            background: url('https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1400&q=80') center/cover no-repeat;
        }
        .page-home .section-cta { background: linear-gradient(135deg, #0f4fa8 0%, #173f85 100%); }
        .page-home .btn-gallery-primary {
            background: transparent;
            color: #0f4fa8;
            border: 1px solid #0f4fa8;
        }
        .page-home .btn-gallery-primary:hover {
            background: #0f4fa8;
            color: #ffffff;
        }
        .page-home .section-header { margin-bottom: 2.5rem; }
        .page-home .section-header .section-decor { width: 90px; height: 4px; margin: 1rem auto 0; border-radius: 999px; background: #f4c542; }
        .page-home .section-header .section-tag { display: inline-flex; color: #0f4fa8; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 1rem; }
        .page-home .section-header h2 { font-size: clamp(2rem, 2.5vw, 2.7rem); line-height: 1.05; color: #0f172a; margin: 0; }
        @keyframes floatArrow { 0%, 100% { transform: translate(-50%, 0); } 50% { transform: translate(-50%, 10px); } }
        .page-home .section { padding: 4rem 0; }
        .page-home .section-program { background: #f8fafb; }
        .page-home .section-gallery { background: #ffffff; }
        .page-home .hero-image-card { min-height: 520px; }
        @media (max-width: 980px) {
            .page-home .hero-banner { grid-template-columns: 1fr; min-height: auto; }
            .page-home .hero-panel { padding: 2.5rem; }
            .page-home .hero-image-card { min-height: 360px; }
            .page-home .program-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .page-home .gallery-image { min-height: 360px; }
        }
        @media (max-width: 640px) {
            .page-home .hero-actions { justify-content: stretch; }
            .page-home .hero-actions .btn-primary-hero,
            .page-home .hero-actions .btn-outline-hero { width: 100%; }
            .page-home .program-grid { grid-template-columns: 1fr; }
            .page-home .hero-image-card { min-height: 280px; }
        }
        .page-home .cta-card {
            max-width: 860px;
            margin: 0 auto;
            display: grid;
            gap: 1.25rem;
            align-items: start;
            grid-template-columns: 1fr;
            padding: 2rem;
            border-radius: 24px;
            background: linear-gradient(135deg, #0f4fa8 0%, #173f85 100%);
            color: #ffffff;
            box-shadow: 0 20px 50px rgba(15,79,168,0.18);
        }
        .page-home .cta-card h2 {
            margin: 0 0 1rem;
            font-size: clamp(1.8rem, 2.5vw, 2.4rem);
            line-height: 1.05;
        }
        .page-home .cta-card p {
            margin: 0;
            max-width: 34rem;
            color: rgba(255,255,255,0.92);
        }
        .page-home .btn-cta-secondary { display: inline-flex; align-items: center; justify-content: center; min-width: 190px; padding: 0.95rem 1.55rem; border-radius: 999px; background: #ffffff; color: #0f4fa8; font-weight: 700; transition: transform .25s ease, box-shadow .25s ease; }
        .page-home .btn-cta-secondary:hover { transform: translateY(-2px); box-shadow: 0 18px 35px rgba(0,0,0,0.12); }
        .page-home .section-tag-light { color: rgba(255,255,255,0.9); }
        .page-home .section-tag-gold { display: inline-flex; color: #f4c542; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 1rem; }
        .page-home .btn-gallery { border-radius: 999px; padding: 0.95rem 1.5rem; transition: transform .25s ease, box-shadow .25s ease, background .25s ease; }
        .page-home .btn-gallery:hover { transform: translateY(-2px); background: #0f4fa8; color: #ffffff; border-color: #0f4fa8; }
        .page-home .footer { background: #071430; color: #dbeafe; padding: 3rem 0 2rem; margin: 0; }
        .page-home .footer a { color: #f4c542; }
        .page-home .footer a:hover { color: #ffffff; }
        .footer-inner { display: grid; gap: 2rem; grid-template-columns: repeat(3, minmax(0,1fr)); align-items: start; }
        .footer-col h4 { margin-bottom: 1rem; color: #ffffff; font-size: 1rem; }
        .brand-footer { font-weight: 800; color: #ffffff; font-size: 1.1rem; letter-spacing: 0.18em; text-transform: uppercase; margin-bottom: 1rem; }
        .footer-copy p { color: #94a3b8; margin: 0; }
        .page-home .reveal { opacity: 0; transform: translateY(35px); transition: opacity .7s ease, transform .7s ease; }
        .page-home .reveal.active { opacity: 1; transform: translateY(0); }
        .page-about .reveal { opacity: 0; transform: translateY(35px); transition: opacity .7s ease, transform .7s ease; }
        .page-about .reveal.active { opacity: 1; transform: translateY(0); }
        .page-about .hero-banner {
            position: relative;
            min-height: 400px;
            display: grid;
            place-items: center;
            overflow: hidden;
            border-radius: 24px;
            background: url('https://images.unsplash.com/photo-1497294815431-9365093b7331?auto=format&fit=crop&w=1400&q=80') center/cover no-repeat;
            margin-bottom: 3rem;
        }
        .page-about .hero-overlay { position: absolute; inset: 0; background: rgba(15,79,168,0.48); }
        .page-about .hero-banner-inner { position: relative; z-index: 2; max-width: 860px; padding: 3rem 1.5rem; }
        .page-about .hero-banner-inner h1 { margin: 0; font-size: clamp(2.8rem, 4vw, 4.5rem); color: #ffffff; line-height: 1.02; letter-spacing: 0.08em; }
        .page-about .hero-breadcrumb .breadcrumb { background: transparent; gap: 0.5rem; padding: 0; margin: 0; }
        .page-about .hero-breadcrumb .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.7); }
        .page-about .hero-breadcrumb a { color: rgba(255,255,255,0.88); font-weight: 500; }
        .page-about .hero-breadcrumb .active { color: #f4c542; }
        .page-about .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2.5rem; align-items: center; }
        .page-about .about-image { min-height: 420px; border-radius: 20px; background: url('https://images.unsplash.com/photo-1510511459019-5dda7724fd87?auto=format&fit=crop&w=1200&q=80') center/cover no-repeat; box-shadow: 0 30px 70px rgba(15,79,168,0.12); }
        .page-about .about-copy { max-width: 620px; }
        .page-about .about-copy h2 { margin: 0 0 1.5rem 0; font-size: clamp(2.5rem, 3.2vw, 3.4rem); line-height: 1.05; color: #0f172a; }
        .page-about .about-copy p { margin: 0; color: #475569; line-height: 1.85; font-size: 1.05rem; }
        .page-about .section-program { background: #f8fafb; }
        .page-about .section-program .program-grid { display: grid; gap: 1rem; grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .page-about .program-pill { display: grid; gap: 0.9rem; place-items: center; min-height: 145px; border-radius: 22px; background: #ffffff; border: 1px solid rgba(15,79,168,0.12); box-shadow: 0 18px 40px rgba(15,79,168,0.08); padding: 1.5rem; transition: transform .25s ease, box-shadow .25s ease, color .25s ease; }
        .page-about .program-pill i { font-size: 1.8rem; color: #6b7280; transition: color .25s ease; }
        .page-about .program-pill:hover { transform: translateY(-4px); box-shadow: 0 26px 55px rgba(15,79,168,0.14); color: #0f4fa8; }
        .page-about .program-pill:hover i { color: #0f4fa8; }
        .page-about .program-pill h3 { margin: 0; font-size: 1rem; font-weight: 700; color: #0f172a; }
        .page-about .activity-row { display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 2rem; align-items: center; }
        .page-about .activity-row.reverse-row { grid-template-columns: 0.9fr 1.1fr; }
        .page-about .activity-photo {
            min-height: 320px;
            border-radius: 20px;
            background-size: cover;
            background-position: center;
            box-shadow: 0 30px 70px rgba(15,79,168,0.12);
            transform: translateY(12px);
            transition: transform .4s cubic-bezier(.2,.9,.2,1);
        }
        .page-about .activity-row.reverse-row .activity-photo {
            transform: translateY(-12px);
        }
        .page-about .activity-photo-1 { background-image: url('https://images.unsplash.com/photo-1524253482453-3fed8d2fe12b?auto=format&fit=crop&w=1200&q=80'); }
        .page-about .activity-photo-2 { background-image: url('https://images.unsplash.com/photo-1518458028785-8fbcd101ebb9?auto=format&fit=crop&w=1200&q=80'); }
        .page-about .activity-photo-3 { background-image: url('https://images.unsplash.com/photo-1511988617509-a57c8a288659?auto=format&fit=crop&w=1200&q=80'); }
        .page-about .activity-photo-4 { background-image: url('{{ asset('images/gambar 4.jpeg') }}'); }
        .page-about .activity-copy { max-width: 560px; }
        .page-about .activity-copy h3 { margin-top: 0.75rem; margin-bottom: 1rem; font-size: clamp(1.7rem, 2.5vw, 2.2rem); color: #0f172a; }
        .page-about .activity-copy p { margin: 0; color: #475569; line-height: 1.85; }
        .page-about .gallery-mini-grid { display: grid; gap: 1rem; grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .page-about .gallery-mini-item { position: relative; min-height: 220px; border-radius: 20px; background-size: cover; background-position: center; overflow: hidden; transition: transform .3s ease, box-shadow .3s ease; }
        .page-about .gallery-mini-item::after { content: ''; position: absolute; inset: 0; background: rgba(15,79,168,0.28); opacity: 0; transition: opacity .3s ease; }
        .page-about .gallery-mini-item:hover { transform: translateY(-4px); box-shadow: 0 24px 55px rgba(15,79,168,0.16); }
        .page-about .gallery-mini-item:hover::after { opacity: 1; }
        .page-about .gallery-mini-item i { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: #ffffff; font-size: 1.5rem; opacity: 0; transition: opacity .3s ease; }
        .page-about .gallery-mini-item:hover i { opacity: 1; }
        .page-about .cta-card.about-cta { display: grid; gap: 1.25rem; grid-template-columns: 1fr auto; padding: 2.25rem 2rem; border-radius: 28px; background: linear-gradient(135deg, #0f4fa8 0%, #173f85 100%); color: #ffffff; box-shadow: 0 26px 75px rgba(15,79,168,0.2); }
        .page-about .cta-card.about-cta h2 { margin: 0; font-size: clamp(2rem, 2.4vw, 2.6rem); line-height: 1.05; }
        .page-about .cta-card.about-cta p { margin: 0; max-width: 34rem; color: rgba(255,255,255,0.92); }
        .page-about .section-header { margin-bottom: 2.5rem; }
        .page-about .section-header .section-tag { display: inline-flex; color: #0f4fa8; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 1rem; }
        .page-about .section-header .section-decor { width: 90px; height: 4px; margin: 1rem auto 0; border-radius: 999px; background: #f4c542; }
        .page-about .section-header h2 { margin: 0; font-size: clamp(2rem, 2.5vw, 2.7rem); line-height: 1.05; color: #0f172a; }
        @media (max-width: 980px) {
            .page-about .about-grid,
            .page-about .activity-row,
            .page-about .gallery-mini-grid { grid-template-columns: 1fr; }
            .page-about .activity-row.reverse-row { grid-template-columns: 1fr; }
            .page-about .cta-card.about-cta { grid-template-columns: 1fr; }
        }
        @media (max-width: 700px) {
            .page-about .hero-banner { min-height: 320px; }
            .page-about .hero-banner-inner { padding: 2rem 1rem; }
            .page-about .section-header { margin-bottom: 1.75rem; }
            .page-about .program-grid { grid-template-columns: 1fr 1fr; }
            .page-about .gallery-mini-item { min-height: 180px; }
        }
        @media (max-width: 540px) {
            .page-about .program-grid { grid-template-columns: 1fr; }
        }

        /* Daftar page styles */
        .page-daftar .hero-banner { min-height: 380px; border-radius: 20px; background: url('{{ asset('images/daftar.jpeg') }}') center/cover no-repeat; position: relative; margin-bottom: 2rem; }
        .page-daftar .hero-overlay { position: absolute; inset: 0; background: rgba(15,79,168,0.46); border-radius: 20px; }
        .page-daftar .hero-banner-inner { position: relative; z-index: 3; padding: 2.25rem 1rem; color: #fff; }
        .page-daftar .card { border-radius: 20px; }
        .page-daftar .form-grid { display: grid; gap: 1rem; grid-template-columns: repeat(2, minmax(0,1fr)); }
        .page-daftar .form-field input, .page-daftar .form-field select, .page-daftar .form-field textarea { border-radius: 12px; border: 1px solid #e6eefc; }
        .page-daftar .btn-cta-primary { background: #f4c542; color: #072036; border-radius: 14px; font-weight: 700; }
        .page-daftar .btn-cta-primary:hover { background: #d9b233; }
        .page-daftar .flow-steps .step { background: #fff; padding: 1rem 1.2rem; border-radius: 12px; box-shadow: 0 12px 30px rgba(15,79,168,0.06); flex: 1; margin: 0.5rem; text-align: center; }
        @media (max-width: 860px) { .page-daftar .form-grid { grid-template-columns: 1fr; } .page-daftar .flow-steps { text-align: center; } }

        /* Gallery page styles */
        .page-gallery .hero-banner { position: relative; min-height: 380px; display: grid; place-items: center; overflow: hidden; border-radius: 20px; background: url('{{ asset('images/gambar 6.jpeg') }}') center/cover no-repeat; margin-bottom: 2.5rem; }
        .page-gallery .hero-overlay { position: absolute; inset: 0; background: rgba(15,79,168,0.48); }
        .page-gallery .hero-banner-inner { position: relative; z-index: 2; max-width: 980px; padding: 2rem 1rem; }
        .page-gallery .hero-banner-inner h1 { margin: 0; font-size: clamp(2rem, 3.6vw, 3.4rem); color: #ffffff; }
        .page-gallery .filters { margin-bottom: 1.5rem; }
        .page-gallery .filter-btn { border-radius: 999px; padding: 0.5rem 1rem; border: none; background: rgba(15,79,168,0.06); color: #0f4fa8; font-weight: 700; transition: all .22s ease; }
        .page-gallery .filter-btn.active, .page-gallery .filter-btn:hover { background: #0f4fa8; color: #ffffff; transform: translateY(-3px); box-shadow: 0 12px 28px rgba(15,79,168,0.12); }
        .page-gallery .gallery-grid { display: grid; gap: 1rem; grid-template-columns: repeat(3, 1fr); }
        .page-gallery .gallery-card { position: relative; border-radius: 20px; overflow: hidden; min-height: 220px; box-shadow: 0 18px 40px rgba(15,79,168,0.08); cursor: pointer; }
        .page-gallery .gallery-thumb { width: 100%; height: 100%; background-size: cover; background-position: center; transition: transform .45s ease; }
        .page-gallery .gallery-card:hover .gallery-thumb { transform: scale(1.06); }
        .page-gallery .gallery-hover { position: absolute; inset: 0; display: grid; place-items: center; opacity: 0; background: linear-gradient(180deg, rgba(15,79,168,0.0), rgba(15,79,168,0.36)); transition: opacity .28s ease; }
        .page-gallery .gallery-card:hover .gallery-hover { opacity: 1; }
        .page-gallery .gallery-title { color: #fff; font-weight: 700; margin-bottom: .5rem; }
        .page-gallery .gallery-zoom i { font-size: 1.3rem; color: #fff; }

        .page-gallery .video-thumb { background: #0f172a; height: 180px; border-radius: 12px; display: grid; place-items: center; color: #fff; font-size: 2.2rem; cursor: pointer; position: relative; overflow: hidden; }
        .page-gallery .video-thumb i { font-size: 3rem; color: rgba(255,255,255,0.9); }

        .page-gallery .moments-grid { display: grid; gap: 1rem; }
        .page-gallery .moment-card { display: grid; grid-template-columns: 200px 1fr; gap: 1rem; align-items: center; padding: 1rem; border-radius: 12px; background: #fff; box-shadow: 0 12px 30px rgba(15,79,168,0.06); }
        .page-gallery .moment-photo { min-height: 120px; background-size: cover; background-position: center; border-radius: 10px; }
        .page-gallery .moment-card:hover { transform: translateY(-6px); box-shadow: 0 26px 55px rgba(15,79,168,0.12); }

        /* Lightbox overlay */
        .lightbox-overlay { position: fixed; inset: 0; display: none; align-items: center; justify-content: center; background: rgba(7,18,40,0.86); z-index: 2000; }
        .lightbox-overlay.active { display: flex; }
        .lightbox-overlay .lightbox-img { max-width: 92%; max-height: 86%; border-radius: 8px; }
        .lightbox-overlay .lightbox-close, .lightbox-overlay .lightbox-prev, .lightbox-overlay .lightbox-next { position: absolute; background: transparent; color: #fff; border: none; font-size: 2rem; }
        .lightbox-overlay .lightbox-close { top: 18px; right: 28px; }
        .lightbox-overlay .lightbox-prev { left: 18px; top: 50%; transform: translateY(-50%); }
        .lightbox-overlay .lightbox-next { right: 18px; top: 50%; transform: translateY(-50%); }

        @media (max-width: 980px) { .page-gallery .gallery-grid { grid-template-columns: repeat(2, 1fr); } .page-gallery .moment-card { grid-template-columns: 1fr; } }
        @media (max-width: 640px) { .page-gallery .gallery-grid { grid-template-columns: 1fr; } .page-gallery .hero-banner-inner h1 { font-size: 1.6rem; } }
        .page-home .btn-light { background: #ffffff; color: #0f4fa8; border-radius: 999px; padding: 0.95rem 1.5rem; }
        .page-home .btn-light:hover { background: #f4f4f4; }
        /* Form styles */
        .form-grid { display: grid; gap: 1rem; grid-template-columns: repeat(2, minmax(0,1fr)); }
        .form-field { display: flex; flex-direction: column; gap: 0.35rem; }
        .form-field label { font-weight: 600; color: #0f172a; font-size: 0.95rem; }
        .form-field input[type="text"], .form-field input[type="email"], .form-field input[type="number"], .form-field textarea, .form-field select { padding: 0.7rem 0.9rem; border-radius: 10px; border: 1px solid #d1d5db; background: #ffffff; font-size: 1rem; color: #0f172a; }
        .form-field textarea { resize: vertical; min-height: 72px; }
        .field-error { color: #b91c1c; font-size: 0.9rem; margin-top: 0.35rem; }
        .form-actions { display: flex; gap: 0.75rem; align-items: center; margin-top: 1rem; }
        @media (max-width: 860px) {
            .form-grid { grid-template-columns: 1fr; }
        }
        .card h2 { margin-top: 0; margin-bottom: 0.75rem; }
        .hero { padding: 2rem; background: #fff8f4; border-radius: 24px; border: 1px solid #f0e5d8; }
        .home-panel { background: linear-gradient(180deg, #ffffff 0%, #eff6ff 100%); border: 1px solid rgba(59, 130, 246, 0.16); border-radius: 32px; padding: 2rem; box-shadow: 0 35px 100px rgba(14, 165, 233, 0.12); }
        .home-main-grid { display: grid; grid-template-columns: minmax(0, 1.5fr) minmax(320px, 1fr); gap: 2rem; align-items: start; }
        .home-primary { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 32px; padding: 2.5rem; min-height: 440px; position: relative; overflow: hidden; }
        .home-primary::before { content: ''; position: absolute; inset: 0; background: radial-gradient(circle at top left, rgba(59, 130, 246, 0.16), transparent 28%), radial-gradient(circle at bottom right, rgba(56, 189, 248, 0.08), transparent 30%); pointer-events: none; }
        .home-primary > * { position: relative; }
        .home-primary h1 { margin: 0; font-size: 3.4rem; line-height: 1.02; color: #0f172a; letter-spacing: 0.14em; }
        .home-welcome { display: block; margin-bottom: 1.4rem; font-size: 0.95rem; color: #2563eb; letter-spacing: 0.22em; font-weight: 700; }
        .home-title { display: block; font-size: 4.4rem; line-height: 0.95; font-weight: 800; color: #1e3a8a; }
        .home-description { margin: 2rem 0 0; max-width: 46rem; color: #334155; font-size: 1.05rem; line-height: 1.9; }
        .home-description strong { color: #1d4ed8; }
        .hero-highlights { display: grid; gap: 1rem; margin-top: 2rem; grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .highlight-card { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 24px; padding: 1.5rem; box-shadow: 0 18px 40px rgba(30, 64, 175, 0.08); }
        .highlight-card h3 { margin: 0 0 0.75rem; color: #1e3a8a; font-size: 1rem; letter-spacing: 0.05em; }
        .highlight-card p { margin: 0; color: #475569; font-size: 0.96rem; line-height: 1.75; }
        .home-secondary { background: linear-gradient(180deg, #1e40af 0%, #2563eb 100%); color: #ffffff; border-radius: 32px; padding: 2.25rem; display: grid; place-items: start; min-height: 440px; }
        .home-secondary .secondary-box { width: 100%; }
        .home-secondary h2 { margin: 0 0 1rem; font-size: 1.35rem; letter-spacing: 0.08em; color: #f8fbff; }
        .home-secondary p { margin: 0; color: rgba(255,255,255,0.95); font-size: 1rem; line-height: 1.9; }
        .about-panel { margin-top: 3rem; display: grid; gap: 1.5rem; grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .about-card { background: linear-gradient(180deg, #ffffff 0%, #eef4ff 100%); border: 1px solid #cbd5e1; border-radius: 26px; padding: 2rem; box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08); transition: transform .18s ease, box-shadow .18s ease; }
        .about-card:hover { transform: translateY(-4px); box-shadow: 0 26px 50px rgba(15, 23, 42, 0.14); }
        .about-card h3 { margin-top: 0; margin-bottom: 0.75rem; color: #1e3a8a; font-size: 1.05rem; letter-spacing: 0.06em; }
        .about-card p { margin: 0; color: #475569; line-height: 1.8; }
        .about-card span { display: inline-flex; align-items: center; justify-content: center; width: 2.75rem; height: 2.75rem; border-radius: 999px; background: #1d4ed8; color: #ffffff; font-weight: 700; margin-bottom: 1rem; }
        .about-header { margin-top: 3rem; }
        .about-header h2 { margin: 0 0 0.75rem; font-size: 1.85rem; color: #0f172a; letter-spacing: 0.08em; }
        .about-header p { margin: 0; color: #475569; line-height: 1.85; }
        @media (max-width: 980px) {
            .home-main-grid { grid-template-columns: 1fr; }
            .home-secondary { min-height: auto; }
            .hero-highlights { grid-template-columns: 1fr; }
            .about-panel { grid-template-columns: 1fr; }
        }
        @media (max-width: 900px) {
            .site-header-inner, .home-main-grid { grid-template-columns: 1fr; }
            .home-main-grid { display: grid; }
            .hero-highlights { grid-template-columns: 1fr; }
            .home-title { font-size: 3rem; }
            .home-panel { padding: 1.5rem; }
        }
        @media (max-width: 860px) {
            .home-main-grid { grid-template-columns: 1fr; }
            .home-secondary { min-height: 260px; }
        }
        .button { display: inline-flex; align-items: center; justify-content: center; padding: 0.9rem 1.2rem; border: none; background: #b4443e; color: white; border-radius: 999px; cursor: pointer; }
        .button-muted { background: #f0e5d8; color: #1f1c18; }
        .message { padding: 1rem 1.1rem; border-radius: 14px; margin-bottom: 1.5rem; }
        .message-success { background: #eaf6f3; border: 1px solid #bad8ce; color: #1f4f44; }
        .message-error { background: #fdecea; border: 1px solid #f1c0b5; color: #7c281f; }
        .footer { margin: 3rem 0 0; padding: 3rem 0 2rem; background: #071430; color: #dbeafe; font-size: 0.95rem; }
        .footer a { color: #f4c542; text-decoration: none; }
        .footer a:hover { color: #ffffff; }
        .footer-inner { display: grid; gap: 2rem; grid-template-columns: repeat(3, minmax(0,1fr)); align-items: start; }
        .footer-col h4 { margin-bottom: 1rem; color: #ffffff; font-size: 1rem; }
        .brand-footer { font-weight: 800; color: #ffffff; font-size: 1.1rem; letter-spacing: 0.18em; text-transform: uppercase; margin-bottom: 1rem; }
        .footer-copy p { color: #94a3b8; margin: 0; }
        /* Admin styles */
        .admin-header { display:flex; justify-content:space-between; align-items:flex-start; gap:1rem; flex-wrap:wrap; }
        .dashboard-welcome { background: linear-gradient(135deg,#4f46e5,#0ea5e9); color:#f8fafc; padding:2rem; border-radius:28px; box-shadow:0 30px 70px rgba(14,165,233,0.18); min-width:280px; }
        .dashboard-welcome h1 { margin:0 0 0.75rem 0; font-size:2.4rem; line-height:1.05; letter-spacing:0.05em; }
        .dashboard-welcome p { margin:0; color:rgba(248,250,252,0.92); line-height:1.85; }
        .dashboard-actions { display:flex; gap:0.75rem; flex-wrap:wrap; margin-top:1.5rem; }
        .dashboard-actions .button, .dashboard-actions .button-muted { min-width:140px; }
        .dashboard-top { display:grid; grid-template-columns: minmax(0,1.8fr) minmax(260px,1fr); gap:1.5rem; align-items:start; margin-bottom:1.5rem; }
        .dashboard-panel { background: linear-gradient(180deg,#ffffff,#f6f9ff); border:1px solid rgba(99,102,241,0.12); border-radius:24px; padding:1.5rem; box-shadow:0 22px 42px rgba(30,64,175,0.08); }
        .dashboard-panel h2 { margin-top:0; margin-bottom:1rem; color:#0f172a; }
        .dashboard-panel p { margin:0; color:#475569; line-height:1.8; }
        .panel-grid { display:grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap:1.5rem; }
        .dashboard-summary { display:grid; grid-template-columns: repeat(auto-fit, minmax(200px,1fr)); gap:1rem; }
        .dashboard-summary .stat-box { min-height:120px; }
        .info-panel { background:#ffffff; border:1px solid #e6eefc; border-radius:22px; padding:1.5rem; box-shadow:0 18px 36px rgba(15,23,42,0.06); }
        .info-panel h3 { margin-top:0; margin-bottom:0.75rem; color:#1e3a8a; }
        .info-panel p { margin:0; color:#475569; line-height:1.75; }
        .table-panel { overflow-x:auto; }
        .admin-table { width:100%; border-collapse:collapse; margin-top:0.75rem; background:#ffffff; border-radius:16px; overflow:hidden; }
        .admin-table th, .admin-table td { text-align:left; padding:0.95rem 0.85rem; border-bottom:1px solid #eef3ff; }
        .admin-table th { color:#475569; font-weight:700; width:32%; background: #f8fbff; }
        .admin-table tr:last-child td { border-bottom:none; }
        .preformatted { background:#0f172a; color:#f8fafc; padding:1rem; border-radius:14px; overflow:auto; max-height:320px; }
        @media (max-width: 980px) {
            .stats-grid { grid-template-columns: 1fr; }
            .dashboard-top, .panel-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="site-header-inner">
            <div class="brand">VIYU ART PROJECT</div>
            <nav class="site-nav">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Tentang</a>
                <a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'active' : '' }}">Galeri</a>
                <a href="{{ route('register.form') }}" class="{{ request()->routeIs('register.form') ? 'active' : '' }}">Daftar</a>
                <a href="{{ route('admin.login') }}" class="{{ request()->routeIs('admin.login') ? 'active' : '' }}">Login Admin</a>
            </nav>
        </div>
    </header>

    <main class="site-main @yield('pageClass')">
        @if(session('success'))
            <div class="message message-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="message message-error">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="message message-error">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin: 0.75rem 0 0 1.25rem; padding-left: 0; list-style: disc;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        <div class="footer-inner container">
            <div class="footer-col footer-brand">
                <div class="brand-footer">VIYU ART PROJECT</div>
                <p>Komunitas seni profesional untuk generasi muda yang ingin berkarya dan tampil di panggung.</p>
            </div>
            <div class="footer-col">
                <h4>Kontak</h4>
                <p>Alamat: Jalan Seni Kreatif No. 12, Jakarta</p>
                <p>WhatsApp: <a href="https://wa.me/6281234567890">+62 812-3456-7890</a></p>
                <p>Instagram: <a href="https://instagram.com/viyuartproject">@viyuartproject</a></p>
                <p>Email: <a href="mailto:info@viyuartproject.id">info@viyuartproject.id</a></p>
            </div>
            <div class="footer-col footer-copy">
                <p>&copy; {{ date('Y') }} Viyu Art Project. Seluruh hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const reveals = document.querySelectorAll('.reveal');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.2 });
            reveals.forEach(el => observer.observe(el));

            const counters = document.querySelectorAll('.stat-number');
            const countObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;
                    const el = entry.target;
                    if (el.dataset.counted) return;
                    const target = parseInt(el.getAttribute('data-target'), 10);
                    let current = 0;
                    const step = Math.ceil(target / 80);
                    const interval = setInterval(() => {
                        current += step;
                        if (current >= target) {
                            current = target;
                            clearInterval(interval);
                        }
                        el.textContent = current + (target > 9 ? '+' : '');
                    }, 18);
                    el.dataset.counted = 'true';
                });
            }, { threshold: 0.5 });
            counters.forEach(el => countObserver.observe(el));

            const slides = document.querySelectorAll('.testimonial-item');
            let slideIdx = 0;
            const showSlide = (index) => {
                slides.forEach((slide, idx) => {
                    slide.classList.toggle('active', idx === index);
                });
            };
            showSlide(slideIdx);
            setInterval(() => {
                slideIdx = (slideIdx + 1) % slides.length;
                showSlide(slideIdx);
            }, 4500);

            const header = document.querySelector('.site-header');
            const onScroll = () => {
                if (!header) return;
                header.classList.toggle('scrolled', window.scrollY > 24);
            };
            onScroll();
            window.addEventListener('scroll', onScroll);

            // Gallery: filtering, lightbox, video modal, load more
            (function galleryScripts() {
                const filterBtns = document.querySelectorAll('.filter-btn');
                const galleryCards = Array.from(document.querySelectorAll('.gallery-card'));
                const lightbox = document.getElementById('lightboxOverlay');
                const lightboxImg = lightbox ? lightbox.querySelector('.lightbox-img') : null;
                const videoOverlay = document.getElementById('videoOverlay');
                const videoFrame = videoOverlay ? videoOverlay.querySelector('iframe') : null;

                function applyFilter(cat) {
                    galleryCards.forEach(card => {
                        const c = card.dataset.category;
                        if (cat === 'all' || c === cat) {
                            card.style.display = '';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                }

                filterBtns.forEach(btn => btn.addEventListener('click', function () {
                    filterBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    applyFilter(this.dataset.filter);
                }));

                // lightbox open
                galleryCards.forEach(card => {
                    card.addEventListener('click', function () {
                        const img = this.querySelector('.gallery-thumb').style.backgroundImage.slice(5, -2);
                        if (!lightbox) return;
                        lightboxImg.src = img;
                        lightbox.classList.add('active');
                        lightbox.setAttribute('aria-hidden', 'false');
                    });
                });

                // close lightbox
                if (lightbox) {
                    lightbox.addEventListener('click', (e) => {
                        if (e.target.classList.contains('lightbox-overlay') || e.target.classList.contains('lightbox-close')) {
                            lightbox.classList.remove('active');
                            lightbox.setAttribute('aria-hidden', 'true');
                            lightboxImg.src = '';
                        }
                    });
                }

                // video thumbs
                const videoThumbs = document.querySelectorAll('.video-thumb');
                videoThumbs.forEach(v => v.addEventListener('click', function () {
                    if (!videoOverlay) return;
                    const src = this.dataset.video;
                    videoFrame.src = src + '?autoplay=1&rel=0';
                    videoOverlay.classList.add('active');
                    videoOverlay.setAttribute('aria-hidden', 'false');
                }));
                if (videoOverlay) {
                    videoOverlay.addEventListener('click', (e) => {
                        if (e.target.classList.contains('lightbox-overlay') || e.target.classList.contains('lightbox-close')) {
                            videoOverlay.classList.remove('active');
                            videoOverlay.setAttribute('aria-hidden', 'true');
                            videoFrame.src = '';
                        }
                    });
                }

                // load more stub (progressive enhancement)
                const loadMore = document.getElementById('loadMore');
                if (loadMore) {
                    loadMore.addEventListener('click', function () {
                        this.textContent = 'Memuat...';
                        setTimeout(() => { this.textContent = 'Muat Lebih Banyak'; alert('Tidak ada konten tambahan dalam demo.'); }, 700);
                    });
                }
            })();

            // Flash success via SweetAlert (Laravel session)
            (function flashSuccess() {
                try {
                    const msg = @json(session('success'));
                    if (msg) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Pendaftaran Berhasil!',
                            text: msg,
                            confirmButtonColor: '#f4c542'
                        });
                    }
                } catch (e) {
                    // ignore if Swal not available
                }
            })();

            // Flash first validation/error message via SweetAlert
            (function flashError() {
                try {
                    const err = @json($errors->first() ?? session('error'));
                    if (err) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan',
                            text: err,
                            confirmButtonColor: '#0f4fa8'
                        });
                    }
                } catch (e) {}
            })();
        });
    </script>
</body>
</html>
