@extends('layouts.admin')

@section('title', 'Ringkasan Statistik') {{-- Ini yang akan muncul di tab browser --}}

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="row align-items-center mb-5">
        <div class="col-md-6">
            <h1 class="h3 font-weight-bold text-slate-800 mb-1">Dashboard Overview</h1>
            <p class="text-muted small mb-0">Selamat datang kembali, <strong>{{ Auth::user()->name }}</strong>. Berikut ringkasan performa hari ini.</p>
        </div>
        <div class="col-md-6 text-md-right mt-3 mt-md-0">
            <span class="d-inline-flex align-items-center bg-white px-3 py-2 rounded-xl shadow-sm border border-slate-100">
                <i class="far fa-calendar-alt text-indigo-500 mr-2"></i>
                <span class="text-slate-600 font-weight-medium small">{{ date('d F Y') }}</span>
            </span>
        </div>
    </div>

    <div class="row">
        @php
        $stats = [
        ['label' => 'Total Artikel', 'value' => $total_artikel, 'icon' => 'fas fa-pen-nib', 'color' => 'indigo', 'route' => 'blog'],
        ['label' => 'Total Portfolio', 'value' => $total_foto, 'icon' => 'fas fa-briefcase', 'color' => 'emerald', 'route' => 'portofolios'],
        ['label' => 'Total Testimoni', 'value' => $total_testimonials, 'icon' => 'fas fa-star', 'color' => 'amber', 'route' => 'testimonials.index'],
        ['label' => 'Data Produk', 'value' => $total_product ?? 0, 'icon' => 'fas fa-box-open', 'color' => 'rose', 'route' => 'produk.index'],
        ];
        @endphp

        @foreach($stats as $stat)
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-modern border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="icon-shape bg-{{ $stat['color'] }}-50 text-{{ $stat['color'] }}-600 rounded-xl">
                            <i class="{{ $stat['icon'] }} fa-lg"></i>
                        </div>
                        <span class="text-{{ $stat['color'] }}-500 small font-weight-bold"><i class="fas fa-arrow-up mr-1 text-xs"></i>Live</span>
                    </div>
                    <a href="{{ route($stat['route']) }}" class="text-decoration-none">
                        <div class="text-xs font-weight-bold text-slate-400 text-uppercase tracking-wider mb-1">{{ $stat['label'] }}</div>
                        <div class="h3 mb-0 font-weight-bold text-slate-800">{{ $stat['value'] }}</div>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row mt-2">
        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="card card-modern border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-slate-800">Aktivitas Terbaru</h6>
                    <span class="badge badge-indigo-soft px-3 py-2 text-indigo-600 rounded-pill small font-weight-bold">Update System</span>
                </div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <div class="bg-slate-50 p-4 rounded-xl text-center">
                                <i class="fas fa-envelope-open-text fa-2x text-slate-300"></i>
                            </div>
                        </div>
                        <div class="col">
                            <h5 class="font-weight-bold text-slate-700 mb-1">Cek Pesan Masuk</h5>
                            <p class="text-muted small mb-0">Jangan lupa cek Gmail secara berkala untuk menanggapi pesanan pelanggan.</p>
                        </div>
                        <div class="col-auto">
                            <a href="https://mail.google.com" target="_blank" class="btn btn-indigo rounded-xl px-4 font-weight-bold">Buka Gmail</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card card-modern border-0 shadow-sm bg-gradient-indigo">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="text-white">
                            <h6 class="text-uppercase tracking-wider text-xs font-weight-bold opacity-80 mb-1">Visual Utama</h6>
                            <h4 class="font-weight-bold mb-0">Banner Slider</h4>
                        </div>
                        <i class="fas fa-images text-white-50 fa-2x"></i>
                    </div>
                    <div class="mb-4">
                        <h2 class="text-white font-weight-bold mb-0">{{ $total_slider }} <span class="text-sm font-weight-normal opacity-70 italic">Slide Aktif</span></h2>
                    </div>
                    <a href="{{ route('home-slider') }}" class="btn btn-white-blur btn-block rounded-xl font-weight-bold text-sm py-2">
                        Kelola Tampilan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Modern Variable & Colors */
    :root {
        --indigo: #6366f1;
        --slate-800: #1e293b;
        --slate-600: #475569;
        --slate-400: #94a3b8;
    }

    body {
        background-color: #f8fafc;
    }

    /* Card Styling */
    .card-modern {
        border-radius: 1.5rem !important;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .card-modern:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08) !important;
    }

    .icon-shape {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .rounded-xl {
        border-radius: 1rem !important;
    }

    /* Custom Colors Palette */
    .bg-indigo-50 {
        background-color: #eef2ff;
    }

    .text-indigo-600 {
        color: #4f46e5;
    }

    .bg-emerald-50 {
        background-color: #ecfdf5;
    }

    .text-emerald-600 {
        color: #059669;
    }

    .bg-amber-50 {
        background-color: #fffbeb;
    }

    .text-amber-600 {
        color: #d97706;
    }

    .bg-rose-50 {
        background-color: #fff1f2;
    }

    .text-rose-600 {
        color: #e11d48;
    }

    /* Button & Gradient */
    .btn-indigo {
        background: var(--indigo);
        color: white;
    }

    .btn-indigo:hover {
        background: #4f46e5;
        color: white;
    }

    .bg-gradient-indigo {
        background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
    }

    .btn-white-blur {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .btn-white-blur:hover {
        background: rgba(255, 255, 255, 0.3);
        color: white;
    }

    .badge-indigo-soft {
        background: #eef2ff;
        color: #6366f1;
    }

    .text-slate-800 {
        color: var(--slate-800);
    }
</style>
@endsection