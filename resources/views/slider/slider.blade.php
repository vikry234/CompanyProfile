<section class="hero">
    <div id="carouselExampleIndicators" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-inner">

            @php
            $i = 0;
            @endphp
            @foreach ($slider as $slideritem)
            <div class="carousel-item {{ $i == 0 ? 'active' : '' }}">
                <div class="parallax-bg" style="background-image: url('{{ asset('uploads/slider/'.$slideritem->image) }}');"></div>
                <div class="overlay"></div>

                <div class="carousel-caption">
                    <h1 class="text-4xl font-extrabold text-white mb-6 tracking-tight"">{{ $slideritem->heading }}</h1>
                    <p class=" text-lg text-white max-w-3xl mx-auto mb-6 leading-relaxed"> {{ $slideritem->description }}</p>
                        @if($slideritem->link)
                        <!-- Tombol Ukuran Kecil/Ramping -->

                        <a href="{{ $slideritem->slug }}"
                            class="inline-flex items-center gap-3 px-6 py-2 rounded-full border-2 border-white text-white font-bold transition-all duration-300 group">
                            {{ $slideritem->link_name }}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:translate-x-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                        @endif
                </div>
            </div>
            @php
            $i++;
            @endphp
            @endforeach

        </div>
        <div class="carousel-indicators">
            @php
            $j = 0;
            @endphp
            @foreach ($slider as $slideritem)
            <div data-bs-target="#carouselExampleIndicators" data-bs-slide-to="{{ $j }}" class="{{ $j == 0 ? 'active' : '' }}"></div>
            @php
            $j++;
            @endphp
            @endforeach
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <script>
        $(document).ready(function() {
            $('#carouselExampleIndicators').carousel({
                interval: 3000,
                pause: false // Slider tidak akan berhenti saat di-hover
            });
        });

        window.addEventListener("scroll", function() {
            let scrollY = window.scrollY;
            let images = document.querySelectorAll(".carousel-item img");

            images.forEach(img => {
                img.style.transform = `translateY(${scrollY * 0.2}px)`;
            });
        });
    </script>
</section>