@extends('layouts.admin')

@section('title', 'Manajemen Navigasi Menu')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-7xl">

    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-6">
        <div>
            <nav class="flex mb-3" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2 text-xs font-semibold uppercase tracking-widest text-slate-400 list-none">
                    <li class="hover:text-indigo-600"><a href="{{ url('dashboard') }}">Dashboard</a></li>
                    <li><i class="fas fa-chevron-right text-[8px]"></i></li>
                    <li class="text-slate-600">Navigasi</li>
                </ol>
            </nav>
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Data Menu</h1>
            <p class="text-slate-500 mt-2 font-medium">Atur struktur link navigasi utama website Anda.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ url('dashboard') }}" class="inline-flex items-center px-5 py-2.5 bg-white border border-slate-200 text-slate-600 text-sm font-bold rounded-2xl hover:bg-slate-50 transition-all shadow-sm">
                <i class="fas fa-arrow-left mr-2 text-slate-400"></i> Kembali
            </a>
            <a href="{{ route('admin.menus.create') }}" class="inline-flex items-center px-6 py-2.5 bg-indigo-600 text-white text-sm font-bold rounded-2xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-200 transition-all active:scale-95">
                <i class="fas fa-plus mr-2"></i> Buat Menu Baru
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-8 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 rounded-r-xl animate-fade-in-down">
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-3"></i>
            <span class="font-bold text-sm">{{ session('success') }}</span>
        </div>
    </div>
    @endif

    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-8 py-6 text-xs font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">No</th>
                        <th class="px-8 py-6 text-xs font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">Nama Menu</th>
                        <th class="px-8 py-6 text-xs font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">Target Link</th>
                        <th class="px-8 py-6 text-xs font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 text-center">Urutan</th>
                        <th class="px-8 py-6 text-xs font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($menus as $menu)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-8 py-6">
                            <span class="text-sm font-bold text-slate-400">#{{ $loop->iteration }}</span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                                    <i class="fas fa-link text-indigo-500 text-xs"></i>
                                </div>
                                <span class="text-slate-700 font-bold tracking-tight">{{ $menu->title }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <code class="text-[11px] font-bold px-3 py-1 bg-slate-100 text-slate-500 rounded-lg">
                                {{ $menu->url }} </code>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-slate-100 text-slate-600 text-xs font-black">
                                {{ $menu->order }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-2">
                                {{-- Edit Button (Jika ada route edit) --}}
                                <a href="{{ route('admin.menus.edit', $menu->id) }}" class="w-10 h-10 flex items-center justify-center rounded-xl bg-amber-50 text-amber-600 hover:bg-amber-500 hover:text-white transition-all shadow-sm">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>

                                <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus menu ini?')"
                                        class="w-10 h-10 flex items-center justify-center rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-500 hover:text-white transition-all shadow-sm border-0 outline-none focus:outline-none">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                    <i class="fas fa-folder-open text-slate-200 text-3xl"></i>
                                </div>
                                <h3 class="text-slate-400 font-bold italic">Belum ada data menu yang tersedia.</h3>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($menus->hasPages())
        <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100">
            {{ $menus->links('pagination::tailwind') }}
        </div>
        @endif
    </div>
</div>

<style>
    /* Animasi halus untuk alert */
    @keyframes fade-in-down {
        0% {
            opacity: 0;
            transform: translateY(-10px);
        }

        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in-down {
        animation: fade-in-down 0.5s ease-out;
    }
</style>
@endsection