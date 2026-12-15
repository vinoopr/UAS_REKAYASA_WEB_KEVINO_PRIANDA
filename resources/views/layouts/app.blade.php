<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Ekskul • Ruang Berkembang')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
@stack('styles')
</head><body>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top"><div class="container py-2">
<a class="navbar-brand fw-bold" href="{{ route('landing') }}"><span class="brand-mark">e.</span> ekskul<span class="text-success">.</span></a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navigation" aria-controls="navigation" aria-expanded="false" aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="navigation"><div class="navbar-nav ms-auto align-items-lg-center gap-3">
<a class="nav-link" href="{{ route('landing') }}">Jelajahi kegiatan</a>
@auth
<a class="nav-link" href="{{ route('ekskul.index') }}">Kelola kegiatan</a>
<form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-dark btn-sm">Keluar</button></form>
@else
<a class="btn btn-dark px-4" href="{{ route('login') }}">Login Admin <span aria-hidden="true">↗</span></a>
@endauth
</div></div></div></nav>
<main class="container py-4 py-lg-5">
@if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
@yield('content')
</main>
<footer class="container border-top py-4 mt-4 d-flex flex-wrap justify-content-between gap-2 small text-secondary"><span>Ekskul • Tempat minat bertemu kesempatan.</span><span>UAS Rekayasa Web / 241011750132</span></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body></html>
