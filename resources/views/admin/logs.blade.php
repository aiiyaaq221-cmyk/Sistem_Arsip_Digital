@extends('layouts.admin')

@section('title', 'Log Aktifitas')

@section('header')
  Log Akses Arsip
@endsection

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

  <div class="bg-white rounded-2xl shadow p-8">
    <h2 class="text-xl font-semibold text-gray-800 mb-4">Riwayat Aktivitas Pengguna</h2>
    <div class="overflow-x-auto rounded-lg">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Waktu</th>
            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Pengguna</th>
            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Nama File</th>
            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-100">
          @forelse ($logs as $log)
            <tr class="hover:bg-gray-50 transition-colors">
              <td class="px-6 py-4 text-sm text-gray-800 whitespace-nowrap">{{ $log->waktu }}</td>
              <td class="px-6 py-4 text-sm text-center font-medium text-indigo-600">{{ $log->user->name ?? 'Tidak diketahui' }}</td>
              <td class="px-6 py-4 text-sm text-center text-gray-700">{{ $log->nama_file }}</td>
              <td class="px-6 py-4 text-sm text-center">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-medium 
                  @if(str_contains(strtolower($log->aksi), 'unduh')) bg-green-100 text-green-800
                  @elseif(str_contains(strtolower($log->aksi), 'unggah')) bg-blue-100 text-blue-800
                  @else bg-gray-100 text-gray-700 @endif">
                  {{ $log->aksi }}
                </span>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="px-6 py-5 text-center text-sm text-gray-500 italic">
                Belum ada log akses yang tersedia.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>
@endsection
