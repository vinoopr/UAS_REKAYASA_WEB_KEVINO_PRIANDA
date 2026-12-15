@extends('layouts.app')
@section('title', $ekskul->nama_kegiatan.' • Ekskul')
@section('content')
<a href="{{ route('ekskul.index') }}" class="text-secondary text-decoration-none small">← Kembali ke daftar</a>
<div class="panel mt-4"><div class="row g-4 align-items-center"><div class="col-lg-6"><img class="detail-image" src="{{ asset('storage/'.$ekskul->gambar) }}" alt="{{ $ekskul->nama_kegiatan }}"></div><div class="col-lg-6"><p class="eyebrow">{{ $ekskul->id_kegiatan }}</p><h1 class="page-heading mb-4">{{ $ekskul->nama_kegiatan }}</h1>
@foreach(['hari'=>'Hari','waktu'=>'Waktu','pembina'=>'Pembina'] as $field=>$label)<div class="meta-row"><span>{{ $label }}</span><strong>{{ $ekskul->$field }}</strong></div>@endforeach
<div class="meta-row"><span>Dibuat</span><span>{{ $ekskul->created_at->format('d/m/Y H:i') }}</span></div><div class="meta-row"><span>Diperbarui</span><span>{{ $ekskul->updated_at->format('d/m/Y H:i') }}</span></div>
<a href="{{ route('ekskul.edit', $ekskul) }}" class="btn btn-dark mt-4">Edit kegiatan</a></div></div></div>
@endsection
