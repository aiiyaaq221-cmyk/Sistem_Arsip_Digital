@extends('layouts.admin')

@section('title', 'Kategori')

@section('header')
    Daftar Kategori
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
    }, 2000); 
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
    // Auto close modal error
    setTimeout(() => {
        const modal = document.getElementById('errorModal');
        if (modal) modal.classList.add('hidden');
    }, 2000);
</script>
@endif

<div class="max-w-6xl mx-auto px-4 mt-6">
    <div class="flex justify-between items-center mb-5">
        <a href="{{ route('admin.kategori_tambah')}}"
            class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md shadow hover:bg-indigo-500 transition">
            <i class="fas fa-plus mr-2"></i> Tambah Kategori
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow p-8">
    <div class="overflow-x-auto">
      <table class="min-w-full text-base text-gray-700">
        <thead class="bg-gray-200 text-gray-800 font-semibold">
            <tr>
                <th class="px-8 py-4 text-left w-1/5">Nama Kategori</th>
                <th class="px-8 py-4 text-center">Deskripsi</th>
                <th class="px-8 py-4 text-center">Jenis Kategori</th>
                <th class="px-8 py-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse ($kategoriList as $kategori)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 text-gray-900">{{ $kategori->nama }}</td>
                <td class="px-6 py-4 text-gray-600 text-center">{{ $kategori->deskripsi }}</td>
                <td class="px-6 py-4 text-gray-600 text-center">{{ $kategori->jenis }}</td>
                <td class="px-6 py-4 text-center">
                    <div class="flex justify-center space-x-2">
                        <a href="{{ route('admin.kategori_edit', ['kategori_edit' => $kategori->id]) }}"
                            class="inline-flex items-center bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1.5 text-sm rounded-md shadow">
                                <i class="fas fa-edit mr-1"></i> Edit
                         
                        </a>
                        
                        <button onclick="openConfirmKategoriModal({{ $kategori->id }})"
                            class="inline-flex items-center px-3 py-1 bg-red-500 text-white text-xs font-semibold rounded hover:bg-red-600 shadow transition">
                            <i class="fas fa-trash mr-1"></i> Hapus
                        </button>

                        <form id="formHapusKategori{{ $kategori->id }}" action="{{ route('admin.kategori_hapus', ['kategori' => $kategori->id]) }}" method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>

                        <!-- Modal Konfirmasi -->
                        <div id="kategoriConfirmModal{{ $kategori->id }}" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
                            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 text-center">
                                <div class="text-red-600 text-3xl mb-3">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <h2 class="text-lg font-semibold mb-2">Konfirmasi Hapus</h2>
                                <p class="text-gray-600">Apakah Anda yakin ingin menghapus kategori ini?</p>
                                <div class="mt-4 flex justify-center gap-4">
                                    <button onclick="closeConfirmKategoriModal({{ $kategori->id }})" class="btn btn-secondary px-6">Batal</button>
                                    <button onclick="submitHapusKategoriForm({{ $kategori->id }})" class="btn btn-danger px-6">Hapus</button>
                                </div>
                            </div>
                        </div>

                        <script>
                            function openConfirmKategoriModal(id) {
                                const modal = document.getElementById('kategoriConfirmModal' + id);
                                modal.classList.remove('hidden');
                            }

                            function closeConfirmKategoriModal(id) {
                                const modal = document.getElementById('kategoriConfirmModal' + id);
                                modal.classList.add('hidden');
                            }

                            function submitHapusKategoriForm(id) {
                                document.getElementById('formHapusKategori' + id).submit();
                            }
                        </script>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="px-6 py-4 text-center text-gray-500 italic">
                    Belum ada kategori yang tersedia.
                </td>
            </tr>
            @endforelse
        </tbody>
      </table>
    </div>
</div>
@endsection
