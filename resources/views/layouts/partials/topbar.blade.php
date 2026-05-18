<!-- TOPBAR -->
<nav class="sticky top-0 z-30 flex h-20 w-full items-center bg-white/80 backdrop-blur-md px-6">

    <!-- Hamburger -->
    <button
        @click="sidebarOpen = !sidebarOpen"
        class="lg:hidden mr-4 w-11 h-11 rounded-xl bg-slate-100 hover:bg-slate-200 transition flex items-center justify-center">

        <i class="fas fa-bars text-slate-700"></i>
    </button>

    <!-- Right -->
    <div class="ml-auto flex items-center gap-4">

        <!-- Dropdown -->
        <div class="relative" x-data="{ open: false }">

            <button
                @click="open = !open"
                @click.away="open = false"
                class="flex items-center gap-3 p-1.5 rounded-2xl hover:bg-slate-50 transition-all">

                <div class="hidden lg:flex flex-col text-right">
                    <span class="text-sm font-bold text-slate-700 leading-none">
                        {{ auth()->user()->name ?? 'Administrator' }}
                    </span>

                    <span class="text-[10px] font-medium text-slate-400 mt-1 uppercase tracking-wider">
                        Online
                    </span>
                </div>

                <div class="relative">
                    <img
                        class="w-10 h-10 rounded-xl object-cover ring-2 ring-slate-100 ring-offset-2"
                        src="{{ asset('sb-admin/img/undraw_profile.svg') }}"
                        alt="Profile">

                    <div class="absolute bottom-0 right-0 w-3 h-3 bg-emerald-500 border-2 border-white rounded-full"></div>
                </div>

                <i
                    class="fas fa-chevron-down text-[10px] text-slate-400 transition-transform duration-300"
                    :class="open ? 'rotate-180' : ''"></i>
            </button>

            <!-- Dropdown Menu -->
            <div
                x-show="open"
                x-transition
                @click.away="open = false"
                class="absolute right-0 mt-3 w-56 origin-top-right bg-white rounded-2xl shadow-2xl border border-slate-100 py-2"
                style="display: none;">

                <div class="px-4 py-3 border-b border-slate-50 mb-1 lg:hidden">
                    <p class="text-sm font-bold text-slate-800">
                        {{ auth()->user()->name ?? 'Admin' }}
                    </p>

                    <p class="text-xs text-slate-400 truncate">
                        {{ auth()->user()->email ?? 'admin@mail.com' }}
                    </p>
                </div>

                <a href="#"
                    class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50">

                    <i class="fas fa-user-circle w-5"></i>
                    Profil Saya
                </a>

                <a href="#"
                    class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50">

                    <i class="fas fa-cog w-5"></i>
                    Pengaturan
                </a>

                <div class="my-1 border-t border-slate-50"></div>

                <a href="#"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    class="flex items-center gap-3 px-4 py-2.5 text-sm text-rose-600 hover:bg-rose-50 font-bold">

                    <i class="fas fa-sign-out-alt w-5"></i>
                    Keluar Sistem
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>

            </div>
        </div>
    </div>
</nav>

<!-- MAIN CONTENT -->
<main class="flex-1 p-4 lg:p-8 overflow-x-hidden">
    {{-- isi content --}}
</main>