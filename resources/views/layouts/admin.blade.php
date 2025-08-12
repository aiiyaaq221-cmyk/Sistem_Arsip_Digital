<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Dashboard')</title>

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    html {
      font-size: 80%; /* Skala tampilan keseluruhan */
    }
    body {
      font-family: 'Inter', sans-serif;
    }
  </style>
</head>
<body class="bg-gray-100 text-gray-900">
  <div class="flex">

    {{-- Sidebar --}}
   <aside class="w-60 bg-white shadow-md border-r border-gray-200 h-screen fixed top-0 left-0 flex flex-col justify-between">
  <div>
    <div class="p-6 border-b border-gray-100">
      <h1 class="text-2xl font-bold text-indigo-600">Docs.io</h1>
      <p class="text-sm text-gray-500 mt-1">Sistem Arsip</p>
    </div>
    <nav class="p-4 flex flex-col gap-4 mt-4 text-sm">
      <a href="{{ route('dashboard') }}"
        class="flex items-center gap-3 px-4 py-2 rounded-lg
              {{ request()->routeIs('dashboard') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
        <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
      </a>
      <a href="{{ route('admin.index') }}"
        class="flex items-center gap-3 px-4 py-2 rounded-lg
              {{ request()->routeIs('admin.index') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
        <i class="far fa-file-alt mr-2 text-gray-500"></i> Daftar Arsip
      </a>
      <a href="{{ route('admin.create') }}"
        class="flex items-center gap-3 px-4 py-2 rounded-lg
              {{ request()->routeIs('admin.create') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
        <i class="fas fa-upload mr-2 text-gray-500"></i> Upload Arsip
      </a>
      <a href="{{ route('admin.kategori') }}"
        class="flex items-center gap-3 px-4 py-2 rounded-lg
              {{ request()->routeIs('admin.kategori') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
        <i class="fas fa-folder-open mr-2 text-gray-500"></i> Kategori
      </a>
      <a href="{{ route('admin.logs') }}"
        class="flex items-center gap-3 px-4 py-2 rounded-lg
              {{ request()->routeIs('admin.logs') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
        <i class="fas fa-list mr-2 text-gray-500"></i> Log Aktivitas
      </a>
      <a href="{{ route('admin.kelola_karyawan')}}"
        class="flex items-center gap-3 px-4 py-2 rounded-lg
              {{ request()->routeIs('admin.kelola_karyawan') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
        <i class="fas fa-users mr-2 text-gray-500"></i> Kelola Karyawan
      </a>
      <a href="{{ route('permintaan.index')}}"
        class="flex items-center gap-3 px-4 py-2 rounded-lg
              {{ request()->routeIs('permintaan.index') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
        <i class="fas fa-lock mr-2 text-gray-500"></i> Permintaan
      </a>
    </nav>
  </div>
  <div class="p-4 border-t border-gray-100">
    <form action="{{ route('logout') }}" method="POST">
      @csrf
      <button type="submit"
        class="w-full flex items-center justify-center bg-red-500 hover:bg-red-600 text-white text-sm px-4 py-2 rounded">
        <i class="bi bi-box-arrow-right mr-2"></i> Logout
      </button>
    </form>
  </div>
</aside>



    {{-- Main Layout (offset by sidebar width) --}}
    <div class="ml-56 w-full h-screen flex flex-col">

      {{-- Header --}}
      <header class="bg-white px-6 py-4 shadow-sm fixed top-0 left-60 right-0 z-10 flex items-center justify-between">
        <h2 class="text-xl md:text-2xl font-semibold">@yield('header')</h2>
      </header>

      {{-- Content Area --}}
      <main class="pt-24 px-4 pb-8 overflow-y-auto flex-1 max-w-screen-lg mx-auto w-full">
        @yield('content') 
      </main>
      
      <!-- {{-- Footer --}}
      <footer class="text-center py-3 bg-indigo-200 border-t text-gray-500 text-xs">
        &copy; 2025 ArsipDigital. All rights reserved.
      </footer> -->
    </div>
  </div>



<script>
  const searchInput = document.querySelector('input[name="search"]');
  const form = document.getElementById('searchForm');
  let timeout = null;

  searchInput.addEventListener('input', function () {
    clearTimeout(timeout);
    timeout = setTimeout(() => {
      form.submit();
    }, 300); // jeda 300ms setelah user berhenti mengetik
  });
</script>



<script>
document.addEventListener('DOMContentLoaded', function () {
    const nipInputs = document.querySelectorAll('.nip-format');

    nipInputs.forEach(input => {
        input.addEventListener('input', function (e) {
            let value = this.value.replace(/\D/g, ''); // hanya angka
            let formatted = '';

            // Format: 8 digit + 6 digit + 1 digit + 3 digit
            if (value.length > 0) formatted += value.substring(0, 8);
            if (value.length > 8) formatted += ' ' + value.substring(8, 14);
            if (value.length > 14) formatted += ' ' + value.substring(14, 15);
            if (value.length > 15) formatted += ' ' + value.substring(15, 18);

            this.value = formatted;
        });
    });
});
</script>

  <!-- AlpineJS -->
  <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @yield('scripts')

</body>
</html>
