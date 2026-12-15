@extends('layouts.app')
@section('title', 'Tambah kegiatan • Ekskul')
@section('content')
<a href="{{ route('ekskul.index') }}" class="text-secondary text-decoration-none small">← Kembali ke daftar</a><p class="eyebrow mt-4">Pengelolaan kegiatan</p><h1 class="page-heading h2 mb-4">Tambah kegiatan</h1>
<div class="panel"><form method="POST" action="{{ route('ekskul.store') }}" enctype="multipart/form-data">@csrf 
@include('ekskul._form')
</form></div>
@endsection
