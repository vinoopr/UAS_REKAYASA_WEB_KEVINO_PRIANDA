@extends('layouts.app')
@section('title', 'Kelola Kegiatan • Ekskul')
@push('styles')<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.min.css">@endpush
@section('content')
<p class="eyebrow">Dashboard admin</p><div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4"><div><h1 class="page-heading h2">Kelola kegiatan</h1><p class="text-secondary mb-0">Halo, {{ auth()->user()->name }}. Semua kegiatan dalam satu tempat.</p></div><div class="d-flex flex-wrap gap-2"><a class="btn btn-outline-dark" href="{{ route('ekskul.export-pdf') }}">↓ Export PDF</a><a class="btn btn-dark" href="{{ route('ekskul.create') }}">+ Tambah Data</a></div></div>
<div class="panel"><div class="table-responsive"><table id="kegiatan-table" class="table table-hover w-100"><caption>Daftar seluruh kegiatan ekstrakurikuler</caption><thead><tr><th>Gambar</th><th>ID kegiatan</th><th>Nama kegiatan</th><th>Hari</th><th>Waktu</th><th>Pembina</th><th>Dibuat</th><th>Diperbarui</th><th>Aksi</th></tr></thead><tbody>
@foreach($kegiatans as $kegiatan)<tr>
<td><img src="{{ asset('storage/'.$kegiatan->gambar) }}" alt="{{ $kegiatan->nama_kegiatan }}" class="thumb"></td><td>{{ $kegiatan->id_kegiatan }}</td><td class="fw-semibold">{{ $kegiatan->nama_kegiatan }}</td><td>{{ $kegiatan->hari }}</td><td>{{ $kegiatan->waktu }}</td><td>{{ $kegiatan->pembina }}</td><td data-order="{{ $kegiatan->created_at->timestamp }}" class="small">{{ $kegiatan->created_at->format('d/m/Y H:i') }}</td><td data-order="{{ $kegiatan->updated_at->timestamp }}" class="small">{{ $kegiatan->updated_at->format('d/m/Y H:i') }}</td>
<td><div class="d-flex gap-1"><a class="btn btn-sm btn-outline-secondary" href="{{ route('ekskul.show', $kegiatan) }}">Detail</a><a class="btn btn-sm btn-outline-success" href="{{ route('ekskul.edit', $kegiatan) }}">Edit</a><form class="delete-form" method="POST" action="{{ route('ekskul.destroy', $kegiatan) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></div></td></tr>@endforeach
</tbody></table></div></div>
@endsection
@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.min.js"></script>
<script>$(function(){ $('#kegiatan-table').DataTable({pageLength:5,lengthMenu:[5,10,25,50],order:[[1,'asc']],columnDefs:[{orderable:false,targets:[0,8]}],language:{search:'Cari kegiatan:',lengthMenu:'Tampilkan _MENU_ data',info:'Menampilkan _START_–_END_ dari _TOTAL_ kegiatan',infoEmpty:'Belum ada kegiatan',infoFiltered:'(dari _MAX_ kegiatan)',emptyTable:'Belum ada kegiatan. Tambahkan kegiatan pertama Anda.',zeroRecords:'Kegiatan tidak ditemukan.',paginate:{first:'Awal',last:'Akhir',next:'Berikutnya',previous:'Sebelumnya'}}}); });
document.addEventListener('submit',function(event){if(event.target.matches('.delete-form')&&!confirm('Hapus kegiatan ini beserta gambarnya?')){event.preventDefault();}});</script>
@endpush
