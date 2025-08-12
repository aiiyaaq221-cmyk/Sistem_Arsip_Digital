@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('header')
    Edit Kategori
@endsection

@section('content')
<div class="max-w-2xl mx-auto px-4 mt-6">
    <div class="bg-white shadow rounded-lg p-6">
        <form action="{{ route('admin.kategori_update', ['kategori_update' => $kategori->id]) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
          <div class="mb-4">
                <label for="jenis" class="block text-sm font-medium text-gray-700">Jenis Kategori</label>
                <select name="jenis" id="jenis"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500"
                    required>
                    <option value="">-- Pilih Jenis --</option>
                    @foreach (['private', 'biasa'] as $jenis)
                        <option value="{{ $jenis }}" {{ $kategori->jenis === $jenis ? 'selected' : '' }}>
                            {{ ucfirst($jenis) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
            <label for="nama" class="block text-sm font-medium text-gray-700">Nama Kategori</label>
            <input type="text" id="nama" name="nama"
                value="{{ old('nama', $kategori->nama) }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="Masukkan nama kategori" required>
            </div>

            <div>
                <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="4"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500"
                    placeholder="Masukkan deskripsi kategori" required>{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
            </div>

            <div class="flex justify-end">
                <a href="{{ route('admin.kategori') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded hover:bg-gray-300 transition">
                    <i class="fas fa-arrow-left mr-2"></i> Batal
                </a>
                <button type="submit"
                    class="ml-3 inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded shadow hover:bg-indigo-500 transition">
                    <i class="fas fa-save mr-2"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
