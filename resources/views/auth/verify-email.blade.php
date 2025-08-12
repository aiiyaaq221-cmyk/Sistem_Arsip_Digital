<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Verify Email</title>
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
    <div class="w-full max-w-md space-y-6">
      <div class="text-left">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Verifikasi Email</h1>
        <p class="text-sm text-gray-600">
          Terima kasih telah mendaftar! Sebelum memulai, silakan verifikasi email Anda dengan mengklik tautan yang baru saja kami kirimkan.
          Jika Anda tidak menerima email, kami akan dengan senang hati mengirim ulang.
        </p>
      </div>

      @if (session('status') == 'verification-link-sent')
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded text-sm">
          Link verifikasi baru telah dikirim ke alamat email Anda.
        </div>
      @endif

      <form method="POST" action="{{ route('verification.send') }}" class="space-y-3">
        @csrf
        <button type="submit" class="w-full py-2 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold rounded-md transition duration-200">
          Kirim Ulang Email Verifikasi
        </button>
      </form>

      <form method="POST" action="{{ route('logout') }}" class="text-center">
        @csrf
        <button type="submit" class="text-sm text-gray-600 hover:text-gray-800 underline">Keluar</button>
      </form>
    </div>
  </div>

  <!-- Right Section (Image) -->
  <div class="hidden md:block w-1/2 h-screen">
    <img src="{{ asset('img/p.jpg') }}" alt="Verify Email Image" class="object-cover w-full h-full" />
  </div>

</body>
</html>
