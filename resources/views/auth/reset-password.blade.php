<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Reset Password</title>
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

  <!-- Left Section -->
  <div class="w-full md:w-1/2 flex items-center justify-center bg-white p-12">
    <div class="w-full max-w-md space-y-8">
      <div class="text-left">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Reset Password</h1>
        <p class="text-sm text-gray-500">Masukkan password baru untuk akun Anda.</p>
      </div>

      {{-- Error Message --}}
      @if ($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded text-sm">
          <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
          <label class="block text-sm text-gray-700 mb-1">Email</label>
          <input type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus
            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="you@example.com" />
        </div>

        <div class="relative">
          <label class="block text-sm text-gray-700 mb-1">Password Baru</label>
          <input type="password" name="password" id="password" required autocomplete="new-password"
            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="••••••••" />
          <button type="button" onclick="togglePassword('password', 'eyeIcon1')" class="absolute right-3 top-10 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
            <i id="eyeIcon1" class="fas fa-eye"></i>
          </button>
        </div>

        <div class="relative">
          <label class="block text-sm text-gray-700 mb-1">Konfirmasi Password</label>
          <input type="password" name="password_confirmation" id="password_confirmation" required autocomplete="new-password"
            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="••••••••" />
          <button type="button" onclick="togglePassword('password_confirmation', 'eyeIcon2')" class="absolute right-3 top-10 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
            <i id="eyeIcon2" class="fas fa-eye"></i>
          </button>
        </div>

        <button type="submit" class="w-full py-2 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold rounded-md transition duration-200">
          Reset Password
        </button>
      </form>
    </div>
  </div>

  <!-- Right Section (Image) -->
  <div class="hidden md:block w-1/2 h-screen">
    <img src="{{ asset('img/p.jpg') }}" alt="Reset Image" class="object-cover w-full h-full" />
  </div>

  <!-- Show/Hide Password Script -->
  <script>
    function togglePassword(inputId, iconId) {
      const input = document.getElementById(inputId);
      const icon = document.getElementById(iconId);

      if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
      } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
      }
    }
  </script>

</body>
</html>
