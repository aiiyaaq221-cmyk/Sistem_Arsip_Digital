@extends('layouts.admin')

@section('title', 'Edit Arsip')

@section('header')
  Edit Arsip
@endsection

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-2xl shadow p-8 space-y-6">
  <form action="{{ route('admin.update', $arsip->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
    @csrf
    @method('PUT')

    {{-- Nama File --}}
    <div>
      <label for="nama_file" class="block text-sm font-medium text-gray-700 mb-1">Nama File</label>
      <input type="text" id="nama_file" name="nama_file" value="{{ old('nama_file', $arsip->nama_file) }}"
             class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500" required>
    </div>

    {{-- Kategori --}}
    <div>
      <label for="kategori_id" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
      <select name="kategori_id" id="kategori_id" required
              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500">
        @foreach ($kategoris as $kategori)
          <option value="{{ $kategori->id }}" {{ $arsip->kategori_id == $kategori->id ? 'selected' : '' }}>
            {{ $kategori->nama }}
          </option>
        @endforeach
      </select>
    </div>

    {{-- File --}}
    <div>
      <label for="file" class="block text-sm font-medium text-gray-700 mb-1">Ganti File Dokumen (Opsional)</label>
      <input type="file" id="file" name="file" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500"/>
      <p class="text-sm text-gray-500 mt-1">File saat ini:
        <a href="{{ asset('storage/' . $arsip->file_path) }}" target="_blank" class="text-indigo-600 underline">
          {{ basename($arsip->file_path) }}
        </a>
      </p>
    </div>

    {{-- Tanggal Upload --}}
    <div>
      <label for="tanggal_upload" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Upload</label>
      <input type="date" id="tanggal_upload" name="tanggal_upload"
             value="{{ old('tanggal_upload', $arsip->tanggal_upload) }}"
             class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500" required>
    </div>

    {{-- Deskripsi --}}
    <div>
      <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
      <textarea id="deskripsi" name="deskripsi" rows="4"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('deskripsi', $arsip->deskripsi) }}</textarea>
    </div>

    {{-- Submit --}}
    <div class="text-right">
      <button type="submit"
              class="inline-flex items-center px-6 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
        <i class="fas fa-save mr-2"></i> Simpan Perubahan
      </button>
    </div>
  </form>
</div>
@endsection
