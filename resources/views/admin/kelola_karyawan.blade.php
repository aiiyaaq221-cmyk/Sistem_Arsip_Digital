@extends('layouts.admin')

@section('title', 'Kelola Karyawan')

@section('header')
    Kelola Karyawan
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
        }, 900); 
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
        }, 900);
    </script>
@endif

<!-- Tombol Tambah Karyawan -->
<div class="max-w-6xl mx-auto px-4 mt-6">
    <div class="flex justify-between items-center mb-5">
        <button class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md shadow hover:bg-indigo-500 transition" data-bs-toggle="modal" data-bs-target="#tambahKaryawanModal">
            <i class="fas fa-plus mr-2"></i>Tambah Karyawan
        </button>
    </div>
</div>

<!-- Modal Tambah Karyawan -->
<div class="modal fade" id="tambahKaryawanModal" tabindex="-1" aria-labelledby="tambahKaryawanModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.kelola_karyawan.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahKaryawanModalLabel">Tambah Karyawan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" class="form-control" placeholder="Masukkan Nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">NIP</label>
                        <input type="text" name="nip" class="form-control nip-format" placeholder="Contoh: 19870625 201403 1 001" required maxlength="25">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Masukkan Email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-control" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin">Admin</option>
                            <option value="karyawan">Karyawan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Daftar Karyawan -->
@if($karyawans->count())
<div class="w-full bg-white p-4 md:p-6 rounded-2xl shadow overflow-auto mt-4">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">Daftar Karyawan</h2>
    <table class="min-w-full table-auto border text-sm text-left">
       <thead class="bg-gray-100">
    <tr>
        <th class="px-4 py-2 border">No</th>
        <th class="px-4 py-2 border">Nama</th>
        <th class="px-4 py-2 border">NIP</th>
        <th class="px-4 py-2 border">Email</th>
        <th class="px-4 py-2 border">Password</th> {{-- Kolom baru --}}
        <th class="px-4 py-2 border">Role</th>
        <th class="px-4 py-2 border">Aksi</th>
    </tr>
</thead>

      <tbody>
    @foreach($karyawans as $index => $karyawan)
    <tr class="hover:bg-gray-50">
        <td class="px-4 py-2 border">{{ $index + 1 }}</td>
        <td class="px-4 py-2 border">{{ $karyawan->name }}</td>
        <td class="px-4 py-2 border">{{ $karyawan->nip }}</td>
        <td class="px-4 py-2 border">{{ $karyawan->email }}</td>
        <td class="px-4 py-2 border truncate max-w-[180px]">
            @if($karyawan->password)
                <code class="text-xs text-gray-700">••••••••••</code>
            @else
                <span class="text-gray-400 text-xs italic">Kosong</span>
            @endif
        </td>
        <td class="px-4 py-2 border">
            @if($karyawan->role == 'admin')
                <span class="bg-blue-500 text-white text-xs font-medium px-2 py-1 rounded">Admin</span>
            @elseif($karyawan->role == 'karyawan')
                <span class="bg-green-500 text-white text-xs font-medium px-2 py-1 rounded">Karyawan</span>
            @else
                <span class="bg-gray-500 text-white text-xs font-medium px-2 py-1 rounded">{{ ucfirst($karyawan->role) }}</span>
            @endif
        </td>
        <td class="px-4 py-2 border">
            <div class="flex gap-2">
                <!-- Tombol Edit -->
                <button class="inline-flex items-center px-3 py-1 bg-yellow-500 text-white text-xs font-semibold rounded hover:bg-yellow-600 shadow transition" data-bs-toggle="modal" data-bs-target="#editModal{{ $karyawan->id }}">
                    <i class="fas fa-edit mr-1"></i>Edit
                </button>

                <!-- Tombol Hapus -->
                <form action="{{ route('admin.kelola_karyawan.destroy', $karyawan->id) }}" method="POST" class="m-0 p-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-3 py-1 bg-red-500 text-white text-xs font-semibold rounded hover:bg-red-600 shadow transition">
                        <i class="fas fa-trash mr-1"></i>Hapus
                    </button>
                </form>
            </div>
        </td>
    </tr>
    @endforeach
</tbody>

    </table>
</div>
@endif

<!-- Modal Edit Karyawan -->
@foreach($karyawans as $karyawan)
<div class="modal fade" id="editModal{{ $karyawan->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $karyawan->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.kelola_karyawan.update', $karyawan->id) }}">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel{{ $karyawan->id }}">Edit Karyawan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" value="{{ $karyawan->name }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">NIP</label>
                        <input type="text" name="nip" value="{{ $karyawan->nip }}" class="form-control nip-format" required maxlength="25">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ $karyawan->email }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-control" required>
                            <option value="admin" {{ $karyawan->role == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="karyawan" {{ $karyawan->role == 'karyawan' ? 'selected' : '' }}>Karyawan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password (opsional)</label>
                        <div class="input-group">
                            <input type="password" name="password" class="form-control" id="password-edit-{{ $karyawan->id }}">
                            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="password-edit-{{ $karyawan->id }}">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endforeach

@endsection

@section('scripts')
<script>
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function () {
            const inputId = this.getAttribute('data-target');
            const input = document.getElementById(inputId);
            const icon = this.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
</script>
@endsection
