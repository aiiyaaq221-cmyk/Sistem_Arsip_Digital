<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard') - Docs.io</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
         html {
        font-size: 90%;
        }
    </style>
</head>
<body class="bg-white text-gray-900">

<!-- Header -->
<header class="fixed top-0 left-0 right-0 z-50 flex items-center justify-between px-6 py-4 bg-blue-500 border-b border-blue-800 text-white w-full">
    <div class="flex items-center space-x-2">
        <i class="fas fa-tag text-white text-lg"></i>
        <span class="font-semibold text-white text-xl">DocuView</span>
    </div>

    <div class="flex items-center space-x-4 flex-1 justify-center">
        <!-- Form pencarian -->
        <form method="GET" action="{{ route('karyawan.index') }}" class="flex items-center space-x-2 max-w-3xl w-full">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                    <i class="fas fa-search text-gray-400 text-sm"></i>
                </div>
                <input type="search" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama file"
                       class="block w-full rounded-lg border border-gray-200 bg-gray-100 py-2 pl-9 pr-4 text-gray-600 placeholder-gray-400 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none text-sm" />
            </div>

            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm flex items-center justify-center">
                <i class="fas fa-search mr-1"></i> Cari
            </button>

            <div>
                <select name="kategori"
                        class="block rounded-lg border border-gray-200 bg-gray-100 py-2 px-4 text-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none text-sm">
                    <option value="">Pilih Kategori</option>
                    @foreach($kategori as $item)
                        <option value="{{ $item->id }}" {{ request('kategori') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            @if(request('search') || request('kategori'))
                <a href="{{ route('karyawan.index') }}"
                   class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg text-sm">
                    Reset
                </a>
            @endif
        </form>
    </div>

<!-- 
    @php
        $user = auth()->user();
        $unreadNotifications = $user->unreadNotifications()->where('type', \App\Notifications\StatusPermintaanAkses::class)->get();
    @endphp

    <div class="relative">
        <button class="relative">
            <i class="fas fa-bell text-xl"></i>
            @if($unreadNotifications->count() > 0)
                <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-500 ring-2 ring-white animate-ping"></span>
            @endif
        </button> -->

        <!-- Dropdown Notifikasi -->
        <!-- @if($unreadNotifications->count() > 0)
            <div class="absolute right-0 mt-2 w-80 bg-white shadow-lg rounded-lg z-50">
                <div class="p-4">
                    <h4 class="font-bold text-gray-700 mb-2">Notifikasi</h4>
                    @foreach ($unreadNotifications as $notif)
                        <div class="mb-2 text-sm text-gray-800 border-b pb-2">
                            <i class="fas fa-info-circle mr-1 text-yellow-500"></i>
                            {{ $notif->data['message'] }}
                        </div>
                    @endforeach

                    <form method="POST" action="{{ route('notifikasi.markAsRead') }}">
                        @csrf
                        <button type="submit" class="text-blue-600 text-sm mt-2 hover:underline">Tandai semua sudah dibaca</button>
                    </form>
                </div>
            </div>
        @endif
    </div> -->

    
    <!-- Foto Profil -->
    <button onclick="toggleModal(true)">
        <img src="{{ asset(Auth::user()->photo ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name)) }}"
             alt="Foto Profil" class="w-10 h-10 rounded-full object-cover">
    </button>

    <!-- Logout -->
    <form action="{{ route('logout') }}" method="POST" class="ml-4">
        @csrf
        <button type="submit" class="text-white hover:text-gray-300">
            <i class="fas fa-sign-out-alt fa-lg"></i>
        </button>
    </form>
</header>

<!-- Main Content -->
<main class="max-w-7xl mx-auto px-6 pt-24 pb-8">
    @yield('content')
</main>

<!-- Footer -->
<footer class="text-center py-4 bg-indigo-200 border-t text-gray-500 text-xs">
    &copy; 2025 ArsipDigital. All rights reserved.
</footer>

<!-- Modal Edit Profil -->
<div id="profileModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-lg w-full max-w-md p-6 relative shadow-lg">
        <h2 class="text-lg font-semibold mb-4 text-gray-700">Edit Profil</h2>
        <form action="{{ route('karyawan.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

           <!-- Nama -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Nama</label>
                <input type="text" name="name" value="{{ Auth::user()->name }}" readonly
                    class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 text-sm 
                  bg-gray-100 cursor-not-allowed text-gray-500">
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-500">Email</label>
                <input type="email" name="email" value="{{ Auth::user()->email }}" readonly
                    class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 text-sm 
                  bg-gray-100 cursor-not-allowed text-gray-500">
            </div>

            <!-- Foto Profil -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Foto Profil</label>
                <input type="file" name="photo"
                       class="mt-1 block w-full text-sm text-gray-600 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                @if(Auth::user()->photo)
                    <img src="{{ asset(Auth::user()->photo) }}" alt="Foto Saat Ini" class="mt-2 w-20 h-20 rounded-full object-cover">
                @endif
            </div>

            <!-- Password Baru -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Password Baru</label>
                <input type="password" name="password"
                       class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Biarkan kosong jika tidak ingin mengganti">
            </div>

            <!-- Konfirmasi Password -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                       class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Tombol -->
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="toggleModal(false)"
                        class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md text-sm">Batal</button>
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Script -->
<script>
    function toggleModal(show) {
        const modal = document.getElementById('profileModal');
        modal.classList.toggle('hidden', !show);
        modal.classList.toggle('flex', show);
    }
</script>




<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<div id="notifModal" class="hidden fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 text-center animate__animated animate__fadeInDown">
        <div id="notifIcon" class="text-3xl mb-3"></div>
        <h2 id="notifTitle" class="text-lg font-semibold mb-2"></h2>
        <p id="notifMessage" class="text-gray-600"></p>
    </div>
</div>

<script>
function showNotif(type, message) {
    const modal = document.getElementById('notifModal');
    const icon = document.getElementById('notifIcon');
    const title = document.getElementById('notifTitle');
    const msg = document.getElementById('notifMessage');

    if (type === 'success') {
        icon.innerHTML = '<i class="fas fa-check-circle text-green-600"></i>';
        title.textContent = 'Berhasil!';
    } else if (type === 'error') {
        icon.innerHTML = '<i class="fas fa-times-circle text-red-600"></i>';
        title.textContent = 'Gagal!';
    }

    msg.textContent = message;
    modal.classList.remove('hidden');

    setTimeout(() => {
        modal.classList.add('hidden');
    }, 3000);
}

function cekNotifikasi() {
    fetch('{{ route('karyawan.cekStatus') }}')
        .then(res => res.json())
        .then(data => {
            if (data.status !== 'pending' && data.status !== 'none') {
                let type = data.status === 'diterima' ? 'success' : 'error';
                let message = data.keterangan || 'Status permintaan Anda telah diproses.';
                showNotif(type, message);
            }
        })
        .catch(err => console.error(err));
}

// Cek saat halaman pertama kali dimuat
cekNotifikasi();

// Kalau mau realtime, aktifkan ini:
// setInterval(cekNotifikasi, 5000);
</script>

<!-- Animasi CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>


</body>
</html>
