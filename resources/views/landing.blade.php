@extends('layouts.app')
@section('content')
<section class="hero mb-5"><div class="row align-items-end g-4"><div class="col-lg-8">
<div class="pill mb-4">● &nbsp; Ruang tumbuh di luar kelas</div>
<h1>Temukan minatmu.<br><span class="text-success">Mulai ceritamu.</span></h1>
<p class="text-muted-green mt-4 mb-4 fs-5">Olahraga, seni, hingga teknologi. Ada ruang untuk setiap bakat dan kesempatan untuk berkembang bersama.</p>
<a href="#kegiatan" class="btn btn-dark px-4 py-3">Jelajahi kegiatan &nbsp; ↓</a></div>
<div class="col-lg-4"><div class="hero-note"><div class="stat-number mb-2">{{ $kegiatans->count() }}<span class="text-success">+</span></div><strong>Pilihan, banyak kemungkinan.</strong><p class="small text-muted-green mt-2 mb-0">Kenali kegiatan, lihat jadwalnya, dan temukan pembina yang akan mendampingimu.</p></div></div></div></section>
<section id="kegiatan"><div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4"><div><p class="eyebrow mb-2">Eksplorasi potensi</p><h2 class="page-heading mb-0">Kegiatan ekstrakurikuler</h2></div><span class="small text-secondary">{{ $kegiatans->count() }} kegiatan tersedia</span></div>
<div class="row g-4">@forelse($kegiatans as $kegiatan)
<div class="col-md-6 col-xl-4"><article class="card activity-card h-100">
<img class="cover" src="{{ asset('storage/'.$kegiatan->gambar) }}" alt="Kegiatan {{ $kegiatan->nama_kegiatan }}" loading="lazy">
<div class="card-body p-4"><div class="activity-id mb-2">{{ $kegiatan->id_kegiatan }}</div><h3 class="fw-bold mb-3">{{ $kegiatan->nama_kegiatan }}</h3>
<div class="meta-row"><span>Hari</span><strong>{{ $kegiatan->hari }}</strong></div><div class="meta-row"><span>Waktu</span><strong>{{ $kegiatan->waktu }}</strong></div><div class="meta-row"><span>Pembina</span><strong>{{ $kegiatan->pembina }}</strong></div>
</div></article></div>
@empty<div class="col-12"><div class="empty-state"><h3>Ruang baru segera hadir.</h3><p class="text-secondary mb-0">Belum ada kegiatan yang ditambahkan.</p></div></div>@endforelse</div></section>
@endsection
