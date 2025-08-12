@extends('layouts.admin')

@section('title', 'Upload Arsip')

@section('header')
    Tambah Dokumen Baru
@endsection

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded-2xl shadow">
    <h1 class="text-xl font-semibold mb-6 text-gray-800">Tambah Dokumen Baru</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 mb-6 rounded-lg">
            <strong>Oops!</strong> Ada masalah dengan input:
            <ul class="list-disc pl-5 mt-2 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Nama File --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama File</label>
            <input type="text" name="nama_file" value="{{ old('nama_file') }}" required
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        {{-- Kategori --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
            <select name="kategori_id" required
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Akses Bebas --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Akses Bebas</label>
            {{-- Tambahkan input hidden terlebih dahulu --}}
            <input type="hidden" name="akses_terbuka" value="0">

            <div class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="akses_terbuka" value="1" class="form-checkbox h-5 w-5 text-indigo-600">
                    <span class="ml-2 text-gray-700">Bisa di-download langsung tanpa minta akses</span>
                </label>
            </div>
        </div>


        {{-- Upload File --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Upload File</label>
            <input type="file" name="file" accept=".pdf" required
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        {{-- Tanggal Upload --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Upload</label>
            <input type="date" name="tanggal_upload" value="{{ old('tanggal_upload') }}" required
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        {{-- Deskripsi --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="3"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('deskripsi') }}</textarea>
        </div>

        {{-- Submit --}}
        <div class="mt-6">
            <button type="submit"
                class="w-full bg-indigo-600 text-white text-sm font-medium py-2 px-4 rounded-lg hover:bg-indigo-500 transition duration-150">
                Simpan Dokumen
            </button>
        </div>
    </form>
</div>
@endsection
