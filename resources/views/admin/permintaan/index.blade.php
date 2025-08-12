@extends('layouts.admin')

@section('title', 'Permintaan Akses')

@section('header')
  Permintaan Akses Dokumen
@endsection

@section('content')
<div class="max-w-5xl mx-auto bg-white rounded-2xl shadow p-8 space-y-6">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Nama Karyawan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Dokumen</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($permintaan as $p)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $p->user->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $p->arsip->nama_file }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($p->status == 'pending')
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">Pending</span>
                        @elseif($p->status == 'diterima')
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">Diterima</span>
                        @else
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">Ditolak</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap space-x-2">
                        <form method="POST" action="{{ route('permintaan.status', [$p->id, 'diterima']) }}" class="inline">
                            @csrf
                            <button class="px-3 py-1 bg-green-500 hover:bg-green-600 text-white rounded text-sm shadow">Terima</button>
                        </form>
                        <form method="POST" action="{{ route('permintaan.status', [$p->id, 'ditolak']) }}" class="inline">
                            @csrf
                            <button class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded text-sm shadow">Tolak</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
