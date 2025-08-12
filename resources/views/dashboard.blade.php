@extends('layouts.admin')

@section('title', 'Dashboard')

@section('header', 'Dashboard Admin')

@section('content')
   
  <!-- pesan bsukses -->
 @if (session('success'))
    <div 
        x-data="{ show: true }" 
        x-init="setTimeout(() => show = false, 3000)" 
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-500"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-90"
        class="fixed top-20 left-1/2 transform -translate-x-1/2 z-50"
    >
        <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-lg shadow-md text-center">
            {{ session('success') }}
        </div>
    </div>
@endif

  <!-- Welcome -->
  <div class="mb-8 bg-white p-6 rounded-xl shadow-sm">
    <h3 class="text-2xl font-semibold">Selamat Datang, {{ Auth::user()->name }} !</h3>
    <p class="text-base text-gray-500 mt-1">Kelola arsip dan pantau aktivitas sistem secara efisien.</p>
  </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
      <div class="bg-indigo-50 border-l-4 border-indigo-500 p-6 rounded-lg shadow">
        <p class="text-lg text-indigo-700">Total Arsip</p>
        <p class="text-3xl font-bold text-indigo-900 mt-2">{{ $totalArsip }}</p>
      </div>
      <div class="bg-green-50 border-l-4 border-green-500 p-6 rounded-lg shadow">
        <p class="text-lg text-green-700">Jumlah Pengguna</p>
        <p class="text-3xl font-bold text-green-900 mt-2">{{ $jumlahPengguna }}</p>
      </div>
      <div class="bg-yellow-50 border-l-4 border-yellow-500 p-6 rounded-lg shadow">
        <p class="text-lg text-yellow-700">Jumlah Kategori</p>
        <p class="text-3xl font-bold text-yellow-900 mt-2">{{ $jumlahKategori }}</p>
      </div>
    </div>

  <!-- Arsip Dokumen Terbaru -->
  <div class="bg-white p-6 rounded-xl shadow-md">
  <h4 class="text-2xl font-semibold mb-5 text-gray-800">📂 Arsip Dokumen Terbaru</h4>
  <ul class="space-y-4">
    @forelse ($arsipTerbaru as $arsip)
      <li class="flex items-start justify-between bg-gray-50 hover:bg-gray-100 p-4 rounded-lg transition duration-200 shadow-sm">
        <div class="flex items-start gap-3">
          <div class="text-indigo-500 text-xl">
            <i class="far fa-file-alt"></i>
          </div>
          <div>
            <p class="text-lg font-semibold text-gray-700">{{ $arsip->nama_file }}</p>
            <p class="text-sm text-gray-500 mt-1">
              Diunggah pada {{ \Carbon\Carbon::parse($arsip->tanggal_upload)->translatedFormat('d F Y') }}
              @if($arsip->kategori)
                • <span class="text-gray-600">Kategori: {{ $arsip->kategori->nama }}</span>
              @endif
            </p>
          </div>
        </div>
        <a href="{{ route('admin.index', $arsip->id) }}" 
           class="inline-flex items-center gap-1 text-sm text-indigo-600 font-medium hover:underline hover:text-indigo-800 transition">
          <i class="bi bi-eye"></i> Lihat
        </a>
      </li>
    @empty
      <li class="text-center text-gray-500 text-sm italic">Belum ada arsip yang diunggah.</li>
    @endforelse
  </ul>
</div>

@endsection


