@extends('layouts.karyawan')

@section('title', 'Dashboard Karyawan')

@if (auth()->user()->unreadNotifications->count() > 0)
    @foreach (auth()->user()->unreadNotifications as $notif)
    <div class="mb-2 flex items-start gap-2">
        <i class="fas fa-info-circle mt-1"></i>
        <span>{{ $notif->data['message'] }}</span>
    </div>
@endforeach

@endif



@section('content')

@if (session('success'))
<div id="successModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 text-center">
        <div class="text-green-600 text-3xl mb-3">
            <i class="fas fa-check-circle"></i>
        </div>
        <h2 class="text-lg font-semibold mb-2">Berhasil!</h2>
        <p class="text-gray-600">{{ session('success') }}</p>
    </div>
</div>
<script>
    setTimeout(() => {
        const modal = document.getElementById('successModal');
        if (modal) modal.classList.add('hidden');
    }, 2000);
</script>
@endif

<!-- Dokumen Terbaru -->
<h1 class="text-3xl font-bold text-gray-800 mb-8">Selamat Datang, {{ Auth::user()->name }}</h1>

@if (!request('search') && !request('kategori'))
<section class="mb-12">
    <h2 class="text-gray-600 text-sm font-semibold uppercase tracking-wide mb-4">Dokumen Terbaru</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @foreach ($dokumenTerbaru as $dokumen)
            <article class="border rounded-xl p-4 shadow-md hover:shadow-lg transition">
                <img src="https://cdn-icons-png.flaticon.com/512/337/337946.png" alt="PDF" class="w-full h-40 object-contain mb-4">
                <h3 class="text-sm font-semibold text-gray-800 mb-1">{{ $dokumen->nama_file }}</h3>
                <p class="text-xs text-gray-500 mb-2">Uploaded: {{ $dokumen->tanggal_upload }}</p>
                <a href="{{ route('karyawan.preview', $dokumen->id) }}" target="_blank" class="inline-block text-sm text-blue-600 hover:text-blue-800 font-medium transition">
                    Lihat
                </a>
            </article>
        @endforeach
    </div>
</section>
@endif


<!-- Daftar Semua Dokumen -->
<section class="mt-12">
    <h2 class="text-gray-600 text-sm font-semibold uppercase tracking-wide mb-4">Daftar Dokumen yang Telah Diunggah</h2>

    <div class="mb-4">
        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')"
            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded shadow">
            + Tambah Dokumen
        </button>
    </div>

    <!-- Modal Tambah Dokumen -->
    <div id="modalTambah" class="fixed inset-0 bg-black bg-opacity-30 z-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
            <button onclick="document.getElementById('modalTambah').classList.add('hidden')"
                class="absolute top-3 right-3 text-gray-500 hover:text-red-500 text-xl">&times;</button>

            <h3 class="text-lg font-semibold text-gray-800 mb-4">Tambah Dokumen Baru</h3>
            <form action="{{ route('karyawan.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label for="nama_file" class="block text-sm font-medium text-gray-700 mb-1">Nama Dokumen</label>
                    <input type="text" name="nama_file" id="nama_file" accept=".pdf" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div class="mb-4">
                    <label for="kategori_id" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="kategori_id" id="kategori_id" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategori as $kat)
                            <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label for="file" class="block text-sm font-medium text-gray-700 mb-1">File Dokumen (PDF)</label>
                    <input type="file" name="file" id="file" accept=".pdf" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div class="flex justify-end">
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    

    @if ($semuaDokumen->isEmpty())
        <p class="text-sm text-red-500">Tidak ada dokumen yang cocok dengan pencarian Anda.</p>
    @else
        <div class="overflow-x-auto bg-white rounded-lg border border-gray-200 shadow">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700">Nama Dokumen</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700">Tanggal Upload</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700">Kategori</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach ($semuaDokumen as $dokumen)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-gray-900">{{ $dokumen->nama_file }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ $dokumen->tanggal_upload }}</td>
                            <td class="px-6 py-3 text-gray-500">{{ $dokumen->kategori->nama ?? '-' }}</td>
                            <td class="px-6 py-4 space-x-2">
                                @php
                                    $arsipBebas = $dokumen->akses_terbuka;
                                    $akses = \App\Models\PermintaanAkses::where('arsip_id', $dokumen->id)
                                                ->where('user_id', auth()->id())
                                                ->first();
                                @endphp

                                {{-- TOMBOL PREVIEW --}}
                                <a href="{{ route('karyawan.preview', $dokumen->id) }}"
                                class="inline-flex items-center bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded-md text-sm shadow">
                                    <i class="fas fa-eye mr-1"></i> Preview
                                </a>

                                {{-- AKSES BERDASARKAN STATUS --}}
                                @if ($arsipBebas)
                                    {{-- Bisa download langsung --}}
                                    <a href="{{ route('karyawan.download', $dokumen->id) }}"
                                        class="inline-flex items-center bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded-md text-sm shadow">
                                        <i class="fas fa-download mr-1"></i> Download
                                    </a>

                                @elseif ($akses)
                                    @if ($akses->status === 'diterima')
                                        {{-- Sudah diizinkan --}}
                                        <a href="{{ route('karyawan.download', $dokumen->id) }}"
                                            class="inline-flex items-center bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded-md text-sm shadow">
                                            <i class="fas fa-download mr-1"></i> Download
                                        </a>
                                    @elseif ($akses->status === 'pending')
                                        {{-- Menunggu persetujuan --}}
                                        <span class="inline-flex items-center bg-gray-400 text-white px-3 py-1.5 rounded-md text-sm shadow">
                                            <i class="fas fa-clock mr-1"></i> Menunggu
                                        </span>
                                    @elseif ($akses->status === 'ditolak')
                                        {{-- Sudah ditolak, hanya tampilkan tanda ditolak --}}
                                        <span class="inline-flex items-center bg-red-500 text-white px-3 py-1.5 rounded-md text-sm shadow">
                                            <i class="fas fa-times-circle mr-1"></i> Ditolak
                                        </span>
                                    @endif

                                @else
                                    {{-- Belum pernah minta akses --}}
                                    <form id="form-permintaan-{{ $dokumen->id }}" action="{{ route('permintaan.kirim', $dokumen->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        <a href="#" onclick="event.preventDefault(); document.getElementById('form-permintaan-{{ $dokumen->id }}').submit();" class="text-yellow-600 hover:text-yellow-700 text-xl">
                                            <i class="fas fa-lock"></i>
                                        </a>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

@endsection
