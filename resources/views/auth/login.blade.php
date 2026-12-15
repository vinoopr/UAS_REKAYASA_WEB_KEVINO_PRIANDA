@extends('layouts.app')
@section('title', 'Login Admin • Ekskul')
@section('content')
<div class="login-shell"><a href="{{ route('landing') }}" class="text-secondary text-decoration-none small">← Kembali ke beranda</a><div class="panel mt-4">
<div class="eyebrow mb-3">Area pengelola</div><h1 class="page-heading h2">Selamat datang kembali.</h1><p class="text-secondary mb-4">Masuk untuk mengelola kegiatan ekstrakurikuler.</p>
<form method="POST" action="{{ route('login.attempt') }}">@csrf
<div class="mb-3"><label class="form-label" for="username">Username</label><input id="username" name="username" value="{{ old('username') }}" class="form-control @error('username') is-invalid @enderror" required autofocus autocomplete="username" maxlength="255">@error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-4"><label class="form-label" for="password">Password</label><input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password" maxlength="255">@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<button class="btn btn-dark w-100 py-3">Masuk ke dashboard &nbsp; →</button></form></div></div>
@endsection
