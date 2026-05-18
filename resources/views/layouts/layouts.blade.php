<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="icon" href="{{ asset('assets/icons/logoDA.ico') }}" type="image/x-icon">
  <link rel="shortcut icon" href="{{ asset('assets/icons/logoDA.png') }}">

  <title>@yield('title') PT Anda</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <!-- magnific -->
  <link rel="stylesheet" href="{{ asset('assets/css/magnific.css') }}">
  <!-- Include Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <!-- Alpine JS -->
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .button-container {
      position: fixed;
      /* Tetap di posisi yang ditentukan */
      bottom: 20px;
      /* Jarak dari bawah */
      right: 20px;
      /* Jarak dari kanan */
      display: flex;
      align-items: center;
      gap: 40px;
      z-index: 1000;
    }

    .whatsapp-button {
      display: flex;
      align-items: center;
      background-color: #25D366;
      color: white;
      padding: 10px 15px;
      border-radius: 5px;
      text-decoration: none;
      font-weight: bold;
    }

    .whatsapp-button img {
      width: 20px;
      height: 20px;
      margin-right: 8px;
    }

    #scrollToTopBtn {
      background-color: #007BFF;
      /* Warna tombol scroll ke atas */
      color: white;
      border: none;
      border-radius: 5px;
      padding: 10px;
      cursor: pointer;
    }
  </style>
</head>

<body>

  {{-- NAVBAR --}}
  @include('layouts.navbar')

  {{-- CONTENT --}}
  @yield('content')

  <!-- Footer -->
  <!-- Jika kodenya adalah kode HEX, tambahkan tanda # -->
  <footer class="relative bg-[#0f172a] text-white py-20 overflow-hidden">
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-[#4f46e5] blur-[210px] rounded-full translate-x-1/2 translate-y-1/2"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">

        <!-- Kolom 1: Profil -->
        <div class="space-y-6">
          <a href="{{ route('home') }}" class="inline-block transform">
            <h3 class="text-4xl font-extrabold text-white mb-6 tracking-tight">Logo</h3>
          </a>
          <div>
            <h3 class="text-xl font-bold tracking-wider uppercase">PT Anda</h3>
            <div class="h-1 w-12 bg-purple-400 mt-2 rounded-full"></div>
          </div>
          <p class="text-indigo-100 leading-relaxed text-sm">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>
        </div>

        <!-- Kolom 2: Sosial Media -->
        <div>
          <h3 class="text-lg font-semibold mb-6">Ikuti Kami</h3>
          <ul class="space-y-4">
            <li>
              <a href="https://www.instagram.com/" target="_blank" class="flex items-center group text-indigo-100 hover:text-white transition-colors">
                <span class="bg-white/10 p-2 rounded-lg group-hover:bg-purple-500 transition-all mr-3">
                  <i class="fab fa-instagram w-5 h-5 flex items-center justify-center"></i>
                </span>
                Instagram
              </a>
            </li>
            <li>
              <a href="https://www.tiktok.com" target="_blank" class="flex items-center group text-indigo-100 hover:text-white transition-colors">
                <span class="bg-white/10 p-2 rounded-lg group-hover:bg-black transition-all mr-3">
                  <i class="fab fa-tiktok w-5 h-5 flex items-center justify-center"></i>
                </span>
                TikTok
              </a>
            </li>
            <li>
              <a href="https://www.youtube.com" target="_blank" class="flex items-center group text-indigo-100 hover:text-white transition-colors">
                <span class="bg-white/10 p-2 rounded-lg group-hover:bg-red-500 transition-all mr-3">
                  <i class="fab fa-youtube w-5 h-5 flex items-center justify-center"></i>
                </span>
                YouTube
              </a>
            </li>
          </ul>
        </div>

        <!-- Kolom 3: Kontak -->
        <div>
          <h3 class="text-lg font-semibold mb-6">Kontak Kami</h3>
          <ul class="space-y-4">
            <li>
              <a href="mailto:emailanda@gmail.com" class="flex items-center group text-indigo-100 hover:text-white transition-colors">
                <span class="bg-white/10 p-2 rounded-lg group-hover:bg-blue-400 transition-all mr-3">
                  <i class="fas fa-envelope w-5 h-5 flex items-center justify-center"></i>
                </span>
                Email Kami
              </a>
            </li>
            <li>
              <a href="https://api.whatsapp.com/send?phone=895377013851" class="flex items-center group text-indigo-100 hover:text-white transition-colors">
                <span class="bg-white/10 p-2 rounded-lg group-hover:bg-green-500 transition-all mr-3">
                  <i class="fab fa-whatsapp w-5 h-5 flex items-center justify-center"></i>
                </span>
                WhatsApp
              </a>
            </li>
          </ul>
        </div>

        <!-- Kolom 4: Alamat & Maps -->
        <div class="space-y-4">
          <h3 class="text-lg font-semibold">Alamat</h3>
          <div class="rounded-xl overflow-hidden shadow-inner border border-indigo-400/30">
            <iframe class="w-full h-32" src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d7930.05751029119!2d106.67963221263561!3d-6.390291138983945!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2s!5e0!3m2!1sid!2sus!4v1777780602223!5m2!1sid!2sus" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
          </div>
          <p class="flex items-start text-xs text-indigo-100 italic leading-snug">
            <i class="fas fa-map-marker-alt mt-1 mr-2 text-purple-300"></i>
            Alamat perushaan
          </p>
        </div>

      </div>

      <!-- Divider -->
      <div class="border-t border-indigo-400/30 mt-12 pt-8 text-center">
        <p class="text-indigo-200 text-sm">
          &copy; 2026 <span class="font-semibold text-white">PT Anda</span>
        </p>
      </div>
    </div>
  </footer>

  <!-- Container Floating Buttons -->
  <div class="fixed bottom-6 right-6 flex flex-col items-end gap-4 z-[9999]">

    <!-- WhatsApp Button -->
    <a href="https://api.whatsapp.com/send?phone=895377013851"
      target="_blank"
      class="flex items-center gap-3 bg-[#25D366] hover:bg-[#20ba5a] text-white px-3 py-3 rounded-full font-bold transition-all hover:-translate-y-1 active:scale-95">
      <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" class="w-8 h-8" alt="WhatsApp">
    </a>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs5.min.js"></script>
  <script src="{{ asset('assets/js/magnific.js') }}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
  <script>
    $('#summernote').summernote({
      placeholder: 'Hello stand alone ui',
      tabsize: 2,
      height: 120,
      toolbar: [
        ['style', ['style']],
        ['font', ['bold', 'underline', 'clear']],
        ['fontsize', ['fontsize']],
        ['fontname', ['fontname']],
        ['color', ['color']],
        ['para', ['ul', 'ol', 'paragraph']],
        ['table', ['table']],
        ['insert', ['link', 'picture', 'video']],
        ['view', ['fullscreen', 'codeview', 'help']]
      ]
    });
  </script>
  <!-- CDN Lenis -->
  <script src="https://unpkg.com/lenis@1.1.13/dist/lenis.min.js"></script>

  <script>
    // Inisialisasi Lenis
    const lenis = new Lenis({
      duration: 0.9, // Kecepatan scroll (semakin besar semakin lambat/halus)
      easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)), // Fungsi matematika untuk kelembutan
      smoothWheel: true
    })

    // Fungsi Loop Animation
    function raf(time) {
      lenis.raf(time)
      requestAnimationFrame(raf)
    }

    requestAnimationFrame(raf)
  </script>
</body>

</html>