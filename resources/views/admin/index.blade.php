@extends('layouts.admin')

@section('title', 'Daftar Arsip')

@section('header')
  Daftar Arsip
@endsection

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
    }, 1000); 
</script>
@endif


@if (session('error'))
<div id="errorModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 text-center">
        <div class="text-red-600 text-3xl mb-3">
            <i class="fas fa-times-circle"></i>
        </div>
        <h2 class="text-lg font-semibold mb-2">Gagal!</h2>
        <p class="text-gray-600">{{ session('error') }}</p>
    </div>
</div>
<script>
    setTimeout(() => {
        const modal = document.getElementById('errorModal');
        if (modal) modal.classList.add('hidden');
    }, 1000);
</script>
@endif


<div class="max-w-7xl mx-auto px-4">
    <form id="searchForm" method="GET" action="{{ route('admin.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4 bg-white p-6 rounded-2xl shadow mb-6">
        {{-- Search --}}
        <div class="col-span-2 relative">
            <label class="block text-sm font-medium text-gray-700 mb-1">Cari Dokumen</label>
            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                <i class="fas fa-search text-gray-400 text-sm"></i>
            </div>
            <input type="search" name="search" value="{{ request('search') }}"
                placeholder="Cari nama file "
                class="w-full rounded-lg border border-gray-300 bg-gray-100 py-2 pl-9 pr-4 text-sm focus:border-indigo-500 focus:ring-indigo-500 focus:outline-none">
        </div>

        {{-- Kategori --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
            <select name="kategori" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-gray-100 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Semua</option>
                @foreach($kategoris as $item)
                    <option value="{{ $item->id }}" {{ request('kategori') == $item->id ? 'selected' : '' }}>
                        {{ $item->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Tanggal --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
            <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-gray-100 focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        {{-- Tombol --}}
        <div class="flex items-end gap-2">
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm">
                <i class="fas fa-filter mr-1"></i> Filter
            </button>

            @if(request('search') || request('kategori') || request('tanggal'))
                <a href="{{ route('admin.index') }}" class="w-full bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg text-sm text-center">
                    Reset
                </a>
            @endif
        </div>
    </form>


    {{-- Tabel Arsip --}}
    <div class="mb-3">
        <a href="{{ route('arsip.backup.download') }}" class="btn btn-success">
            <i class="fa fa-download"></i> Backup Arsip
        </a>
    </div>
    
 <div class="bg-white p-6 rounded-2xl shadow-md">
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto text-sm text-left text-gray-700">
                <thead class="bg-gray-100 text-gray-800 font-semibold">
                    <tr>
                        <th class="px-4 py-3 border-b">No</th>
                        <th class="px-4 py-3 border-b">No Dokumen</th>
                        <th class="px-4 py-3 border-b">Nama File</th>
                        <th class="px-4 py-3 border-b ">File</th>
                        <th class="px-4 py-3 border-b">Kategori</th>
                        <th class="px-4 py-3 border-b">Tanggal Upload</th>
                        <th class="px-4 py-3 border-b">Deskripsi</th>
                        <th class="px-4 py-3 border-b text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($arsips as $index => $arsip)
                        <tr class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-gray-50' }} border-b hover:bg-gray-100">
                            <td class="px-4 py-3">{{ $index + 1 }}</td>
                            <td class="px-4 py-3">{{ $arsip->no_dokumen }}</td>
                            <td class="px-4 py-3">{{ $arsip->nama_file }}</td>
                            <td class="px-4 py-3">
                            @if ($arsip->file)
                                    <span class="text-gray-800">
                                        {{ Str::after($arsip->file, '_') }}
                                    </span>
                                @else
                                    <span class="text-gray-400 italic">Tidak ada file</span>
                                @endif
                            </td>

                            <td class="px-4 py-3 text-center">{{ $arsip->kategori->nama ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $arsip->tanggal_upload }}</td>
                            <td class="px-4 py-3">{{ $arsip->deskripsi }}</td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex justify-center space-x-2">
                                    <a href="{{ route('admin.preview', $arsip->id) }}" target="_blank"
                                    class="inline-flex items-center bg-blue-500 hover:bg-blue-600 text-white px-2 py-1.5 text-sm rounded-md shadow">
                                        <i class="fas fa-eye mr-1"></i> Preview
                                    </a>
                                    <a href="{{ route('admin.edit', $arsip->id) }}"
                                    class="inline-flex items-center bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1.5 text-sm rounded-md shadow">
                                        <i class="fas fa-edit mr-1"></i> Edit
                                    </a>
                                    <a href="{{ route('admin.download', $arsip->id) }}"
                                    class="inline-flex items-center bg-green-500 hover:bg-green-600 text-white px-2 py-1.5 text-sm rounded-md shadow">
                                        <i class="fas fa-download mr-1"></i> Download
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-gray-500 italic">
                                Belum ada arsip yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
