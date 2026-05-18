@extends('layouts.admin')

@section('page-title', 'Edit Menu: ' . $menu->title)

@section('content')
<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-black text-slate-900">Edit Menu</h1>
        <a href="{{ route('admin.menus.index') }}" class="text-sm font-bold text-slate-400 hover:text-rose-500 transition-colors">
            <i class="fas fa-times mr-1"></i> Batal
        </a>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 p-8 md:p-10">
        <form action="{{ route('admin.menus.update', $menu->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="space-y-2">
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Label Menu</label>
                <input type="text" name="title" value="{{ old('title', $menu->title) }}"
                    class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-500 transition-all font-bold text-slate-800 outline-none"
                    placeholder="Contoh: Beranda" required>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">
                    Pilih Halaman
                </label>

                <select name="page_id"
                    class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-500 transition-all font-bold text-slate-700 outline-none">

                    <option value="">-- Pilih Halaman --</option>

                    @foreach($pages as $page)
                    <option value="{{ $page->id }}"
                        {{ old('page_id', $menu->page_id ?? '') == $page->id ? 'selected' : '' }}>
                        {{ $page->title }}
                    </option>
                    @endforeach
                </select>

                <p class="text-[10px] text-slate-400 ml-1 font-medium italic">
                    URL menu akan otomatis mengikuti slug halaman.
                </p>
            </div>
            <div class="space-y-2">
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Urutan (Order)</label>
                <input type="number" name="order" value="{{ old('order', $menu->order) }}"
                    class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-500 transition-all font-bold text-slate-700 outline-none"
                    required>
            </div>

            <button type="submit" class="w-full py-5 bg-indigo-600 text-white text-sm font-black rounded-2xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 uppercase tracking-widest">
                Update Menu
            </button>
        </form>
    </div>
</div>
@endsection