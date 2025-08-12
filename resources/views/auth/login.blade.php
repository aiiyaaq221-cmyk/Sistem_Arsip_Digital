<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
          }
        }
      }
    }
  </script>
</head>
<body class="min-h-screen flex font-sans">

  <!-- Left Section (Form) -->
  <div class="w-full md:w-1/2 flex items-center justify-center bg-white p-12">
    <div class="w-full max-w-md space-y-8">
      <div class="text-left">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">Log In</h1>
        <p class="text-sm text-gray-500">Akses Cepat dan Arsip yang Aman</p>
      </div>

      {{-- Tampilkan error umum (validasi dll) --}}
      @if ($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded text-sm">
          <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- {{-- Tampilkan pesan error dari session (misal "akun nonaktif") --}}
      @if(session('error'))
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded text-sm mb-4">
          {{ session('error') }}
        </div>
      @endif -->

      <form method="POST" action="{{ route('login') }}" class="space-y-5" autocomplete="off">
      @csrf

      {{-- NIP --}}
      <div class="relative mb-4">
          <label for="nip" class="block text-sm text-gray-700 mb-1">NIP</label>
          <input id="nip" type="text" name="nip" required
              maxlength="18"
              pattern="\d{18}"
              oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 18);"
              class="nip-format w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="Masukkan NIP Anda"
              value="" {{-- selalu kosong --}}
              autocomplete="off"
              readonly onfocus="this.removeAttribute('readonly');">
          <small class="text-gray-500">Maksimal 18 digit angka</small>
      </div>

      {{-- Password --}}
      <div class="relative">
          <label class="block text-sm text-gray-700 mb-1">Password</label>
          <input type="password" name="password" id="password" required
              class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="••••••••"
              autocomplete="new-password"
              readonly onfocus="this.removeAttribute('readonly');">
          <button type="button" onclick="togglePassword()" class="absolute right-3 top-10 transform -translate-y-1/2 text-gray-500 hover:text-gray-700 focus:outline-none">
              <i id="eyeIcon" class="fas fa-eye"></i>
          </button>
      </div>

      {{-- Lupa Password --}}
      <div class="text-right text-sm">
          @if (Route::has('password.request'))
              <a href="{{ route('password.request') }}" class="text-blue-500 hover:underline">Lupa Password?</a>
          @endif
      </div>

      {{-- Tombol Login --}}
      <button type="submit" class="w-full py-2 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold rounded-md transition duration-200">
          Log in
      </button>
  </form>

  <script>
  function togglePassword() {
      const password = document.getElementById('password');
      const icon = document.getElementById('eyeIcon');
      if (password.type === 'password') {
          password.type = 'text';
          icon.classList.remove('fa-eye');
          icon.classList.add('fa-eye-slash');
      } else {
          password.type = 'password';
          icon.classList.remove('fa-eye-slash');
          icon.classList.add('fa-eye');
      }
  }
  </script>

<!-- 
      <p class="text-center text-sm text-gray-600 mt-6">
        Belum Punya akun?
        @if (Route::has('register'))
          <a href="{{ route('register') }}" class="text-blue-500 font-semibold hover:underline">Buat Akun</a>
        @endif
      </p> -->
    </div>
  </div>

  <!-- Right Section (Image) -->
  <div class="hidden md:block w-1/2 h-screen">
    <img src="{{ asset('img/p.jpg') }}" alt="komputer" class="object-cover w-full h-full" />
  </div>

  <!-- Show/Hide Password Script -->
  <script>
    function togglePassword() {
      const passwordInput = document.getElementById("password");
      const eyeIcon = document.getElementById("eyeIcon");

      if (passwordInput.type === "password") {
        passwordInput.type = "text";
        eyeIcon.classList.remove("fa-eye");
        eyeIcon.classList.add("fa-eye-slash");
      } else {
        passwordInput.type = "password";
        eyeIcon.classList.remove("fa-eye-slash");
        eyeIcon.classList.add("fa-eye");
      }
    }
  </script>
</body>
</html>
