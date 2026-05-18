@extends('layouts.layouts')

@section('title')
Berita -
@endsection

@section('content')

<style>
    .text-link {
        background-color: #FF4C51;
        display: inline-block;
        padding: 4px 12px 0;
        border-radius: 10px;
        text-decoration: none;
        color: white;
        transition: background-color 0.3s, color 0.3s;
    }

    .text-link:hover {
        background-color: #E64449;
        /* Background color on hover */
        color: #fff;
    }

    a {
        font-size: 15px;
        color: white;
    }
    
    @media only screen and (max-width: 1440px) {
        a {
            font-size: 10px;
        }
    }
</style>

{{-- BERITA --}}
<section id="heroo" style="margin-top: 90px;">
    <div class="container col-xxl-6 text-center text-white">
        <div class="title">
                <div class="hero-text">Formulir Pendaftaran</div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h2 class="fw-bold">
            Brosur PPDB Daarul Azmi
        </h2>
        <h3>2024/2025</h3>
        <p style="text-align: justify; width: 21rem;" class="mb-4">Silahkan klik tombol dibawah untuk unduh brosur dan formulir pendaftaran</p>

        @foreach ($textLinks as $textLink)
        <ul>
            <li style="list-style: none;" class="text-link navbar">
                <div class="text-brosur">
                    <h5><i class="fa-solid fa-file-arrow-down"></i> <a href="{{ $textLink->url }}">{{ $textLink->judul }}</a></h5>
                </div>
            </li>
        </ul>
        @endforeach
    </div>
</section>

{{-- BERITA --}}
@endsection