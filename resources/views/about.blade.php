@extends('layouts.home')

@section('content')
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>About Us - One-Health (Simple)</title>
  <meta name="description" content="Tentang One-Health - misi, visi, tim kami" />

  <style>
    :root{--accent:#28c2a3;--muted:#6b7280;--bg:#f7fbf9;--card:#ffffff}
    *{box-sizing:border-box}
    body{font-family:Inter,system-ui,Arial,Helvetica,sans-serif;margin:0;background:var(--bg);color:#0f172a}
    a{color:var(--accent);text-decoration:none}

    .hero{
        display:flex;
        align-items:center;
        justify-content:center;
        height:360px;
        background-image:url('{{ asset('front_end/assets/img/bg_image_1.jpg') }}');
        background-size:cover;
        background-position:center;
        position:relative;
    }
    .hero::after{content:'';position:absolute;inset:0;background:linear-gradient(180deg,rgba(5,8,10,0.45),rgba(5,8,10,0.25))}
    .hero-inner{position:relative;color:#fff;text-align:center}
    .hero h1{font-size:36px;margin:0 0 8px}
    .btn{display:inline-block;padding:10px 16px;border-radius:8px;background:var(--accent);color:#fff;font-weight:600}

    .container{max-width:1100px;margin:0 auto;padding:24px}

    .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-top:-40px}
    .card{background:var(--card);padding:18px;border-radius:10px;box-shadow:0 6px 18px rgba(15,23,42,0.08);display:flex;align-items:center;gap:14px}
    .badge{width:46px;height:46px;border-radius:10px;background:#f0fdfa;display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--accent)}

    section.content{padding:48px 24px}
    .two-col{display:grid;grid-template-columns:1fr 360px;gap:28px}

    .card-box{background:#fff;padding:18px;border-radius:10px;box-shadow:0 6px 18px rgba(15,23,42,0.04)}

    .team{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-top:18px}
    .member{background:#fff;padding:18px;border-radius:10px;text-align:center}
    .avatar{width:86px;height:86px;border-radius:999px;margin:0 auto 12px;display:flex;align-items:center;justify-content:center;font-weight:700;background:linear-gradient(135deg,#e8fffa,#fff)}

    footer{padding:28px 0;text-align:center;color:var(--muted);font-size:14px}
  </style>

</head>

<body>

  <div class="hero">
    <div class="hero-inner container">
      <h1>About Us — Membuat hidup lebih sehat</h1>
      <p>Kami menyediakan layanan kesehatan yang mudah diakses, modern, dan dapat dipercaya.</p>
      <a class="btn" href="/contact">Hubungi Kami</a>
    </div>
  </div>

  <div class="container">
    <div class="grid">
      <div class="card">
        <div class="badge">✓</div>
        <div>
          <strong>Visi</strong>
          <div style="color:var(--muted);font-size:13px">Menjadi layanan kesehatan digital terpercaya untuk semua.</div>
        </div>
      </div>

      <div class="card">
        <div class="badge">⚕</div>
        <div>
          <strong>Misi</strong>
          <div style="color:var(--muted);font-size:13px">Memberi akses cepat ke dokter dan informasi kesehatan.</div>
        </div>
      </div>

      <div class="card">
        <div class="badge">★</div>
        <div>
          <strong>Nilai</strong>
          <div style="color:var(--muted);font-size:13px">Profesional, Empati, Inovasi.</div>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container two-col">
      <div>
        <h2>Tentang Kami</h2>
        <p style="color:var(--muted);line-height:1.6">
            One-Health adalah platform yang menyatukan layanan konsultasi dokter, jadwal kontrol, dan informasi medis terpercaya.
        </p>

        <h3 style="margin-top:18px">Layanan Utama</h3>
        <ul style="color:var(--muted);line-height:1.6">
          <li>Konsultasi online dengan dokter bersertifikat</li>
          <li>Penyimpanan riwayat kesehatan digital</li>
          <li>Penjadwalan janji temu dan pengingat</li>
        </ul>

        <h3 style="margin-top:18px">Kenapa Memilih Kami?</h3>
        <p style="color:var(--muted);line-height:1.6">
            Antarmuka sederhana dan proses cepat yang memudahkan pasien.
        </p>
      </div>

      <aside class="card-box">
        <h4>Kontak Singkat</h4>
        <p style="color:var(--muted)">
          Telepon: +00 123 4455 6668<br>Email: mail@example.com
        </p>
        <p style="margin-top:12px"><a href="/contact">Form Kontak</a></p>
      </aside>
    </div>

    <div class="container" style="margin-top:28px">
      <h3 style="text-align:center">Tim Kami</h3>
      <div class="team">
        <div class="member">
          <div class="avatar">AR</div>
          <strong>Dr. bukhoiri</strong>
          <div style="color:var(--muted);font-size:13px">Spesialis Umum</div>
        </div>

        <div class="member">
          <div class="avatar">KS</div>
          <strong>Dr. Kartika S</strong>
          <div style="color:var(--muted);font-size:13px">Spesialis Anak</div>
        </div>

        <div class="member">
          <div class="avatar">ML</div>
          <strong>Ms. Maya L</strong>
          <div style="color:var(--muted);font-size:13px">Support & Admin</div>
        </div>
      </div>
    </div>
  </section>

</body>
</html>

@endsection
