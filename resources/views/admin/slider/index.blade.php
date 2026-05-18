@extends('layouts.admin')

@section('title', 'Kelola Slider')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-7xl">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-6">
        <div>
            <nav class="flex mb-3" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2 text-xs font-semibold uppercase tracking-widest text-slate-400 list-none">
                    <li class="hover:text-indigo-600"><a href="{{ url('dashboard') }}">Admin</a></li>
                    <li><i class="fas fa-chevron-right text-[8px]"></i></li>
                    <li class="text-slate-600">Banner Depan</li>
                </ol>
            </nav>
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Manajemen Slider</h1>
            <p class="text-slate-500 mt-2 font-medium">Atur visual utama yang akan muncul di halaman depan website Anda.</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ url('dashboard') }}" class="inline-flex items-center px-5 py-2.5 bg-white border border-slate-200 text-slate-600 text-sm font-bold rounded-2xl hover:bg-slate-50 transition-all shadow-sm">
                <i class="fas fa-arrow-left mr-2 text-slate-400"></i> Kembali
            </a>
            <a href="{{ url('add-slider') }}" class="inline-flex items-center px-6 py-2.5 bg-indigo-600 text-white text-sm font-bold rounded-2xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-200 transition-all active:scale-95">
                <i class="fas fa-plus mr-2"></i> Tambah Slider
            </a>
        </div>
    </div>

    @if (session()->has('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="fixed bottom-10 right-10 z-50">
        <div class="bg-slate-900 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-4 animate-bounce-short">
            <div class="w-8 h-8 bg-emerald-500 rounded-full flex items-center justify-center">
                <i class="fas fa-check text-xs"></i>
            </div>
            <span class="font-bold text-sm">{{ session('success') }}</span>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse ($slider as $item)
        <div class="group relative bg-white rounded-[2.5rem] overflow-hidden border border-slate-100 shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-indigo-100 transition-all duration-500 hover:-translate-y-2">
            <div class="relative aspect-[16/9] overflow-hidden">
                <img src="{{ asset('uploads/slider/'.$item->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">

                <div class="absolute top-5 left-5">
                    @if ($item->status == '1')
                    <span class="px-4 py-1.5 bg-slate-900/80 backdrop-blur-md text-white text-[10px] font-black uppercase tracking-widest rounded-full border border-white/20">
                        <i class="fas fa-eye-slash mr-1.5"></i> Hidden
                    </span>
                    @else
                    <span class="px-4 py-1.5 bg-emerald-500/90 backdrop-blur-md text-white text-[10px] font-black uppercase tracking-widest rounded-full border border-white/20 shadow-lg">
                        <i class="fas fa-check mr-1.5"></i> Active
                    </span>
                    @endif
                </div>

                <div class="absolute inset-0 duration-300 flex items-center justify-center gap-3">
                    <a href="{{ url('edit-slider/'. $item->id) }}"
                        class="w-12 h-12 bg-white text-indigo-600 rounded-2xl flex items-center justify-center transition-all transform translate-y-4 group-hover:translate-y-0 duration-300">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('slider.destroy', $item->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="button"
                            class="w-12 h-12 bg-white text-rose-500 rounded-2xl flex items-center justify-center transition-all transform translate-y-4 group-hover:translate-y-0 duration-300 delay-75 btn-delete border-0 outline-none focus:outline-none"
                            title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="p-6">
                <div class="flex items-start justify-between gap-4">
                    <div class="space-y-1">
                        <p class="text-[10px] font-bold text-indigo-500 uppercase tracking-[0.2em]">Headline</p>
                        <h3 class="text-lg font-extrabold text-slate-800 leading-tight group-hover:text-indigo-600 transition-colors">
                            {{ $item->heading }}
                        </h3>
                    </div>
                    <div class="text-slate-200 font-black text-3xl italic">
                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-24 bg-slate-50 rounded-[3rem] border-2 border-dashed border-slate-200 flex flex-col items-center justify-center">
            <div class="w-20 h-20 bg-white rounded-3xl shadow-sm flex items-center justify-center text-slate-300 mb-6">
                <i class="fas fa-images text-3xl"></i>
            </div>
            <h3 class="text-slate-800 font-bold text-xl">Belum ada slider</h3>
            <p class="text-slate-400 mt-2">Mulai tambahkan banner visual untuk mempercantik landing page Anda.</p>
        </div>
        @endforelse
    </div>

    <div class="mt-12">
        {{ $slider->links() }}
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.btn-delete').forEach(button => {

        button.addEventListener('click', function(e) {

            e.preventDefault();

            const form = this.closest('form');

            Swal.fire({
                title: 'Hapus Slider?',
                text: "Slider yang dihapus tidak dapat dikembalikan.",
                icon: 'warning',

                showCancelButton: true,

                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',

                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',

                reverseButtons: true,

                customClass: {
                    popup: 'rounded-[2rem]',
                    title: 'text-slate-800 font-black',
                    htmlContainer: 'text-slate-500',
                    confirmButton: 'rounded-xl px-5 py-3 font-bold',
                    cancelButton: 'rounded-xl px-5 py-3 font-bold'
                }

            }).then((result) => {

                if (result.isConfirmed) {
                    form.submit();
                }

            });

        });

    });
</script>
@endsection