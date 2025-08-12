<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Forgot Password</title>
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
        <h1 class="text-4xl font-bold text-gray-800 mb-2">Forgot Password</h1>
        <p class="text-sm text-gray-500">Masukkan email Anda untuk mendapatkan tautan reset password.</p>
      </div>

      {{-- Tampilkan pesan status (jika berhasil kirim email) --}}
      @if (session('status'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded text-sm">
          {{ session('status') }}
        </div>
      @endif

      {{-- Tampilkan error validasi --}}
      @if ($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded text-sm">
          <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
          <label class="block text-sm text-gray-700 mb-1">Email</label>
          <input type="email" name="email" value="{{ old('email') }}" required autofocus
            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Masukkan Email Aktif anda"/>
        </div>

        <button type="submit" class="w-full py-2 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold rounded-md transition duration-200">
          Kirim Link Reset Password
        </button>
      </form>

      <div class="flex justify-between text-sm text-gray-600">
        <a href="{{ route('login') }}" class="text-blue-500 hover:underline">Login</a>
      </div>
    </div>
  </div>

  <!-- Right Section (Image) -->
  <div class="hidden md:block w-1/2 h-screen">
    <img src="{{ asset('img/p.jpg') }}" alt="background" class="object-cover w-full h-full" />
  </div>

</body>
</html>
