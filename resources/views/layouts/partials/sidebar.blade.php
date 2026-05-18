<!-- Overlay Mobile -->
<div
    x-show="sidebarOpen"
    @click="sidebarOpen = false"
    x-transition.opacity
    class="fixed inset-0 bg-black/50 z-40 lg:hidden"
    style="display: none;">
</div>

<!-- SIDEBAR -->
<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed top-0 left-0 z-50 h-screen overflow-y-auto w-64 bg-[#1E293B] text-white shadow-xl flex flex-col transition-transform duration-300 lg:translate-x-0">

    <!-- Logo -->
    <div class="flex items-center justify-center py-6 px-4">
        <a href="{{ route('dashboard') }}">
            <h3 class="text-3xl font-extrabold tracking-tight">
                Logo
            </h3>
        </a>
    </div>

    <hr class="border-white/10 mx-4 mb-4">

    <!-- MENU -->
    <nav class="flex-1 px-4 space-y-2 overflow-y-auto">

        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all group
                {{ request()->routeIs('dashboard*') ? 'bg-white/10 text-white font-bold' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">

            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span class="text-sm">Dashboard</span>
        </a>

        <div class="px-4 py-2">
            <p class="text-[10px] font-black uppercase tracking-widest text-white/40">
                Content Management
            </p>
        </div>

        <!-- Artikel -->
        <a href="{{ route('blog') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all group
                {{ request()->routeIs('blog*') ? 'bg-white/10 text-white font-bold' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">

            <i class="fas fa-newspaper"></i>
            <span class="text-sm">Artikel</span>
        </a>

        <!-- Produk -->
        <a href="{{ route('produk.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all group
                {{ request()->routeIs('produk*') ? 'bg-white/10 text-white font-bold' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">

            <i class="fas fa-box-open"></i>
            <span class="text-sm">Produk</span>
        </a>

        <!-- Portofolio -->
        <a href="{{ route('portofolios') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all group
                {{ request()->routeIs('portofolios*') ? 'bg-white/10 text-white font-bold' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">

            <i class="fas fa-image"></i>
            <span class="text-sm">Portofolio</span>
        </a>

        <!-- Testimoni -->
        <a href="{{ route('testimonials.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all group
                {{ request()->routeIs('testimonials.index*') ? 'bg-white/10 text-white font-bold' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">

            <i class="fas fa-comment-dots"></i>
            <span class="text-sm">Testimoni</span>
        </a>

        <!-- <div class="px-4 py-2 mt-4">
            <p class="text-[10px] font-black uppercase tracking-widest text-white/40">
                Settings & Pages
            </p>
        </div> -->

        <!-- Slider -->
        <a href="{{ route('home-slider') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all group
                {{ request()->routeIs('home-slider*') ? 'bg-white/10 text-white font-bold' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">

            <i class="fas fa-sliders-h"></i>
            <span class="text-sm">Slider</span>
        </a>

        <!-- Content Page -->
        <a href="{{ route('admin.pages.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all group
                {{ request()->routeIs('admin.pages.index*') ? 'bg-white/10 text-white font-bold' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">

            <i class="fas fa-file-alt"></i>
            <span class="text-sm">Content Page</span>
        </a>

        <!-- Menu -->
        <a href="{{ route('admin.menus.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all group
                {{ request()->routeIs('admin.menus.index*') ? 'bg-white/10 text-white font-bold' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">

            <i class="fas fa-bars"></i>
            <span class="text-sm">Menu</span>
        </a>

    </nav>

    <!-- Footer -->
    <div class="p-4 border-t border-white/10 text-center lg:hidden">
        <button
            @click="sidebarOpen = false"
            class="w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 transition-colors inline-flex items-center justify-center">

            <i class="fas fa-times text-sm"></i>
        </button>
    </div>
</aside>