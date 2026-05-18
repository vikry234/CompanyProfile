<section id="join" class="py-16 bg-white">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="flex flex-col items-center text-center">

            <div class="w-full mb-10" data-aos="fade-up">
                @if($page->image)
                <img src="{{ asset('storage/'.$page->image) }}"
                    alt="{{ $page->title }}"
                    loading="lazy"
                    class="mx-auto rounded-[2.5rem] max-h-[400px] object-cover">
                @endif
            </div>

            <div class="w-full max-w-2xl">
                {{-- Font Heading dipaksa ke Sans-serif --}}
                <h1 class="text-3xl md:text-4xl font-extrabold mb-6 tracking-tight lg:text-5xl" text-gray-900 data-aos="fade-up" data-aos-delay="100">
                    {{ $page->title }}
                </h1>

                {{-- Wrapper untuk konten Summernote --}}
                <div class="summernote-custom-wrapper text-slate-600 leading-relaxed text-base md:text-lg mb-8" data-aos="fade-up" data-aos-delay="200">
                    {{-- Gunakan strip_tags jika hanya ingin ringkasan teks tanpa style editor --}}
                    {{ Str::words(strip_tags($page->content), 50, '...') }}
                </div>

                @if($page->button_text && $page->button_link)
                <a href="{{ url($page->button_link) }}" class="inline-flex items-center gap-3 px-8 py-3 bg-gray-900 text-white rounded-full font-bold hover:bg-black transition-all duration-300" data-aos="fade-up" data-aos-delay="300">
                    {{ $page->button_text }}
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:translate-x-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
                @endif
            </div>

        </div>
    </div>
</section>

{{-- Tambahkan Style ini di file CSS Anda atau di bagian bawah file ini --}}
<style>
    /* Memaksa font agar sama dengan standar modern/Tailwind */
    .summernote-custom-wrapper {
        font-family: 'Inter', 'ui-sans-serif', 'system-ui', -apple-system, sans-serif !important;
        text-align: justify;
    }

    @media (min-width: 1024px) {
        .summernote-custom-wrapper {
            text-align: center;
        }
    }

    .summernote-custom-wrapper p {
        font-family: inherit !important;
        color: inherit !important;
        line-height: inherit !important;
        margin-bottom: 1rem;
    }
</style>