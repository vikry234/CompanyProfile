@php
use App\Models\Menu;
$menus = Menu::with('children.children.children.page','page')
->whereNull('parent_id')
->orderBy('order')
->get();
@endphp

<link href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<!-- OWL-CAROUSEL -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
<!-- OWL-CAROUSEL -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<!-- Main Navbar -->
<nav x-data="{ 
    open: false, 
    view: 'main',
    atTop: true 
}"
  @scroll.window="atTop = (window.pageYOffset > 10 ? false : true)"
  class="fixed top-0 left-0 right-0 z-[100] bg-white font-sans transition-all duration-300">

  <div class="max-w-7xl mx-auto px-6">
    <div class="flex justify-between items-center h-24">
      <!-- Logo -->
      <div class=" flex-shrink-0">
        <a href="{{ route('home') }}">
          <h3 class="text-4xl font-extrabold text-gray-900 tracking-tight">Logo</h3>
        </a>
      </div>

      <!-- Desktop Menu (Hidden on Mobile) -->
      <div class="hidden lg:flex items-center gap-10">
        <div class="hidden lg:flex items-center gap-8">
          <a href="{{ route('home') }}" class="text-sm font-bold text-gray-800">Beranda</a>
          <a href="/about" class="text-sm font-bold text-gray-800">Tentang Kami</a>
          <!-- Solusi -->
          <!-- <div class="static group" x-data="{ megaOpen: false }" @mouseenter="megaOpen = true" @mouseleave="megaOpen = false">
            <button class="flex items-center gap-1 text-sm font-bold text-gray-800 group py-8">
              Solusi <i class="fas fa-caret-down text-xs transition-transform" :class="megaOpen ? 'rotate-180' : ''"></i>
            </button>

            <div x-show="megaOpen"
              x-transition:enter="transition ease-out duration-200"
              x-transition:enter-start="opacity-0 translate-y-4"
              x-transition:enter-end="opacity-100 translate-y-0"
              x-cloak
              class="absolute left-0 right-0 top-full bg-white border-t border-gray-100 shadow-2xl overflow-hidden">

              <div class="max-w-7xl mx-auto flex h-[400px]" x-data="{ tab: 'labor' }">
                <div class="w-1/4 bg-gray-50/50 border-r border-gray-100 py-6">
                  <nav class="flex flex-col">
                    <button @mouseenter="tab = 'labor'" :class="tab === 'labor' ? 'bg-white text-blue-900 border-r-4 border-blue-900 shadow-sm' : 'text-gray-600'" class="flex items-center gap-3 px-8 py-4 text-left text-sm font-bold transition-all">
                      <i class="fas fa-user-friends w-5"></i> Labor Supply
                    </button>
                    <button @mouseenter="tab = 'hr'" :class="tab === 'hr' ? 'bg-white text-blue-900 border-r-4 border-blue-900 shadow-sm' : 'text-gray-600'" class="flex items-center gap-3 px-8 py-4 text-left text-sm font-bold transition-all">
                      <i class="fas fa-id-badge w-5"></i> HR Professional Service
                    </button>
                    <button @mouseenter="tab = 'bpo'" :class="tab === 'bpo' ? 'bg-white text-blue-900 border-r-4 border-blue-900 shadow-sm' : 'text-gray-600'" class="flex items-center gap-3 px-8 py-4 text-left text-sm font-bold transition-all">
                      <i class="fas fa-cogs w-5"></i> BPO
                    </button>
                    <button @mouseenter="tab = 'platform'" :class="tab === 'platform' ? 'bg-white text-blue-900 border-r-4 border-blue-900 shadow-sm' : 'text-gray-600'" class="flex items-center gap-3 px-8 py-4 text-left text-sm font-bold transition-all">
                      <i class="fas fa-laptop-code w-5"></i> Platform
                    </button>
                  </nav>
                </div>

                <div class="w-3/4 p-12 relative">
                  <div x-show="tab === 'labor'" class="grid grid-cols-2 gap-12">
                    <div>
                      <h4 class="font-bold text-gray-900 mb-2">Sales & Marketing</h4>
                      <p class="text-sm text-gray-500 leading-relaxed">SPG/SPB dan canvasser berpengalaman untuk berbagai industri</p>
                    </div>
                    <div>
                      <h4 class="font-bold text-gray-900 mb-2">Inventory & Supply Chain</h4>
                      <p class="text-sm text-gray-500 leading-relaxed">Staff warehouse untuk membantu dari persediaan hingga pemasok stok</p>
                    </div>
                    <div class="col-span-2">
                      <h4 class="font-bold text-gray-900 mb-2">Store Operations</h4>
                      <p class="text-sm text-gray-500 leading-relaxed">Kru toko yang mengawasi dan memastikan operasional harian toko dengan tepat</p>
                    </div>
                  </div>

                  <div x-show="tab === 'hr'" class="grid grid-cols-2 gap-12">
                    <div>
                      <h4 class="font-bold text-gray-900 mb-2">Executive Search</h4>
                      <p class="text-sm text-gray-500">Mencari talenta level atas untuk perusahaan Anda.</p>
                    </div>
                  </div>

                  <div class="absolute bottom-10 right-12">
                    <a href="#" class="flex items-center gap-2 text-sm font-bold text-blue-800 hover:gap-3 transition-all">
                      Service Overview <i class="fas fa-arrow-right"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div> -->

          <div class="relative group" x-data="{ indOpen: false }" @mouseenter="indOpen = true" @mouseleave="indOpen = false">
            <a href="{{ route('produk.all') }}" class="text-sm font-bold text-gray-800">Produk</a>
          </div>

          <a href="{{ route('portofolio') }}" class="text-sm font-bold text-gray-800">Portofolio</a>
          <a href="/berita" class="text-sm font-bold text-gray-800">Berita</a>
          <!-- <a href="#" class="text-sm font-bold text-gray-800">Blog</a> -->
          @foreach($menus as $menu)

          @include('components.menu-item',['menu'=>$menu])

          @endforeach
        </div>

        <div class="hidden lg:block">
          <a href="/#contact" class="bg-gray-900 text-contact text-white px-4 py-2 rounded text-sm font-bold flex items-center gap-3 hover:bg-black transition-colors">
            <i class="far fa-envelope"></i> Hubungi Kami
          </a>
        </div>
      </div>

      <!-- Hamburger Button -->
      <button @click="open = true; view = 'main'" class="lg:hidden text-gray-800">
        <i class="fas fa-bars text-xl"></i>
      </button>
    </div>
  </div>

  <!-- FULLSCREEN MOBILE OVERLAY -->
  <div x-show="open"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="translate-x-full"
    x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="translate-x-0"
    x-transition:leave-end="translate-x-full"
    x-cloak
    class="fixed inset-0 bg-white z-[110] flex flex-col lg:hidden">

    <!-- Header Overlay -->
    <div class="flex justify-between items-center px-6 h-20 border-b border-gray-50">
      <template x-if="view === 'main'">
        <h3 class="text-4xl font-extrabold text-gray-900 tracking-tight">Logo</h3>
      </template>
      <template x-if="view !== 'main'">
        <button @click="view = 'main'" class="flex items-center gap-2 font-bold text-gray-800">
          <i class="fas fa-arrow-left text-sm"></i> Kembali
        </button>
      </template>
      <button @click="open = false" class="text-gray-800">
        <i class="fas fa-times text-2xl"></i>
      </button>
    </div>

    <!-- Scrollable Content Area -->
    <div class="flex-1 overflow-y-auto px-6 py-6">

      <div x-show="view === 'main'" x-transition>
        <div class="flex flex-col gap-6">
          <a href="{{ route('home') }}" class="text-sm font-semibold text-gray-800">Beranda</a>
          <a href="/about" class="text-sm font-bold text-gray-800">Tentang Kami</a>
          <a href="{{ route('portofolio') }}" class="text-sm font-bold text-gray-800">Portofolio</a>
          <a href="/berita" class="text-sm font-bold text-gray-800">Berita</a>
          <!-- <button @click="view = 'solusi'" class="flex justify-between items-center text-sm font-semibold text-gray-800">
            Solusi <i class="fas fa-caret-right text-gray-400"></i>
          </button> -->
          <a href="{{ route('produk.all') }}" class="text-sm font-semibold text-gray-800">Produk</a>
          <a href="/#contact" class="bg-gray-900 text-contact text-white px-4 py-2 rounded text-sm font-bold flex items-center gap-3 hover:bg-black transition-colors">
            <i class="far fa-envelope"></i> Hubungi Kami
          </a>
        </div>
      </div>

      <!-- <div x-show="view === 'solusi'" x-transition>
        <h3 class="text-2xl font-bold mb-8">Solusi</h3>
        <div class="flex flex-col gap-8">
          <a href="#" class="flex justify-between items-center group">
            <div class="flex items-center gap-4">
              <div class="w-10 h-10 rounded-full border border-blue-100 flex items-center justify-center text-blue-600">
                <i class="fas fa-user-friends"></i>
              </div>
              <span class="font-bold text-gray-700">Labor Supply</span>
            </div>
            <i class="fas fa-caret-right text-gray-400"></i>
          </a>
          <a href="#" class="flex justify-between items-center group">
            <div class="flex items-center gap-4">
              <div class="w-10 h-10 rounded-full border border-purple-100 flex items-center justify-center text-purple-600">
                <i class="fas fa-star"></i>
              </div>
              <span class="font-bold text-gray-700">HR Professional Service</span>
            </div>
            <i class="fas fa-caret-right text-gray-400"></i>
          </a>
        </div>
      </div> -->
    </div>
  </div>
</nav>

<div class="h-24 md:h-30"></div>

<style>
  /* Hilangkan scroll pada body saat menu mobile terbuka */
  [x-cloak] {
    display: none !important;
  }
</style>