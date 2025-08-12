@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('header')
    Tambah Kategori
@endsection

@section('content')

<div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow mt-6">
    <form action="{{ route('admin.kategori_simpan') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="jenis" class="block text-sm font-medium text-gray-700 mb-1">Jenis Kategori</label>
            <select name="jenis" id="jenis"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500"
                required>
                <option value="">-- Pilih Jenis --</option>
                <option value="private">Private</option>
                <option value="biasa">Biasa</option>
            </select>
        </div>
        <div class="mb-4">
            <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
            <input type="text" name="nama" id="nama"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="Masukkan nama kategori" required>
            <!-- Error message contoh -->
            <p class="text-red-500 text-xs mt-1 hidden">Nama kategori wajib diisi.</p>
        </div>

        <div class="mb-4">
            <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" rows="3"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="Masukkan deskripsi (opsional)"></textarea>
            <!-- Error message contoh -->
            <p class="text-red-500 text-xs mt-1 hidden">Deskripsi tidak boleh lebih dari 255 karakter.</p>
        </div>

        <div class="flex justify-end">
            <a href="{{ route('admin.kategori') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded-lg hover:bg-gray-300 mr-2">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
            <button type="submit"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-500">
                <i class="fas fa-save mr-2"></i> Simpan
            </button>
        </div>
    </form>
</div>
@endsection
