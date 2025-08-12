<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Confirm Password</title>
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
        <h1 class="text-4xl font-bold text-gray-800 mb-2">Confirm Password</h1>
        <p class="text-sm text-gray-500">Ini adalah area yang aman. Harap konfirmasi password Anda sebelum melanjutkan.</p>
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

      <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <div class="relative">
          <label class="block text-sm text-gray-700 mb-1">Password</label>
          <input type="password" name="password" id="password" required autocomplete="current-password"
            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="••••••••" />
          <button type="button" onclick="togglePassword()" class="absolute right-3 top-10 transform -translate-y-1/2 text-gray-500 hover:text-gray-700 focus:outline-none">
            <i id="eyeIcon" class="fas fa-eye"></i>
          </button>
        </div>

        <div class="flex justify-end">
          <button type="submit" class="py-2 px-6 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold rounded-md transition duration-200">
            Konfirmasi
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Right Section (Image) -->
  <div class="hidden md:block w-1/2 h-screen">
    <img src="{{ asset('img/p.jpg') }}" alt="background" class="object-cover w-full h-full" />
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
