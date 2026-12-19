@props(['technicians'])

{{-- Teknisi mitra: data asli dari database (teknisi yang sudah diverifikasi admin) --}}
<section id="teknisi" class="l-section bg-white" aria-labelledby="tech-heading">
    <div class="max-w-6xl mx-auto px-5 sm:px-8">

        {{-- Header --}}
        <div class="mb-12 reveal">
            <p class="eyebrow text-fm-primary mb-4">Teknisi Mitra</p>
            <h2 id="tech-heading" class="display-lg text-fm-dark"
                style="font-size: clamp(1.875rem, 4vw, 3rem);">
                Butuh bantuan teknisi?
            </h2>
            <p class="body-lg mt-4">Teknisi berikut sudah diverifikasi admin dan bisa langsung dibooking dari hasil diagnosis.</p>
        </div>

        @if($technicians->isEmpty())
        <p class="text-fm-muted reveal">Belum ada teknisi yang terverifikasi.</p>
        @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($technicians as $idx => $tech)
            <a href="{{ route('technicians.show', $tech) }}" class="reveal reveal-d{{ $idx + 1 }} review-card card-lift relative block">

                <div class="flex items-center gap-3 mb-5">
                    <div class="w-11 h-11 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0 bg-fm-primary" style="font-size:.875rem;">
                        {{ collect(explode(' ', $tech->user->name))->take(2)->map(fn ($word) => mb_substr($word, 0, 1))->implode('') }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-fm-dark truncate" style="font-size:.9375rem;letter-spacing:-.01em;">{{ $tech->user->name }}</p>
                        <p class="text-fm-muted" style="font-size:.8125rem;">{{ $tech->specialization }}</p>
                    </div>
                    <div class="flex items-center gap-1 flex-shrink-0">
                        <svg class="w-4 h-4 text-fm-accent" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <span class="font-bold text-fm-dark" style="font-size:.875rem;font-variant-numeric:tabular-nums;">{{ number_format((float) $tech->rating, 1) }}</span>
                    </div>
                </div>

                @if($tech->description)
                <p class="text-fm-dark mb-5" style="font-size:.9375rem;line-height:1.7;">{{ $tech->description }}</p>
                @endif

                <p class="pt-4 border-t border-gray-100 text-fm-muted" style="font-size:.8125rem;">
                    {{ $tech->service_area }} · {{ $tech->experience_years }} thn pengalaman · {{ $tech->completed_jobs }} pekerjaan selesai
                </p>

            </a>
            @endforeach
        </div>
        @endif

        <div class="text-center mt-12 reveal">
            <a href="{{ route('technicians.index') }}" class="link-arrow text-base">
                Lihat semua teknisi <span aria-hidden="true">→</span>
            </a>
        </div>

    </div>
</section>
