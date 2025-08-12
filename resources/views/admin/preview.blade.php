@extends('layouts.admin')

@section('title', 'Preview')

@section('header')
    Lihat Dokumen
@endsection

@section('content')
<a href="{{ route('admin.index') }}"
   class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded-lg hover:bg-primary-300 mr-2">
    <i class="fas fa-arrow-left mr-2"></i> Kembali
</a>

<div class="container mt-4">
    <div class="card shadow rounded border-0">
        <div class="card-body">
            <h5 class="mb-4">📄 Nama File: <strong>{{ $arsip->nama_file }}</strong></h5>

            @if(Storage::disk('public')->exists('arsip/' . $arsip->file))
                <iframe 
                    src="{{ asset('storage/arsip/' . $arsip->file) }}" 
                    width="100%" 
                    height="600px" 
                    frameborder="0"
                    style="border: 1px solid #e0e0e0; border-radius: 8px;">
                </iframe>
            @else
                <div class="alert alert-danger" role="alert">
                    File tidak ditemukan. Pastikan file telah berhasil diunggah.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
