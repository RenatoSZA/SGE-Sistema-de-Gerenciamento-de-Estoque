@props([
    'file',
    'caption',
    'badge' => null,
])

<figure class="bg-black/25 border border-white/15 rounded-2xl overflow-hidden shadow-lg flex flex-col group hover:border-brand-yellow/50 transition-all">
    <a href="{{ asset('images/wiki_prints/' . $file) }}" target="_blank" rel="noopener noreferrer" class="block relative overflow-hidden bg-black/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-yellow" title="Clique para ampliar a imagem em nova guia">
        <img src="{{ asset('images/wiki_prints/' . $file) }}"
             alt="{{ $caption }}"
             loading="lazy"
             class="w-full h-auto object-cover group-hover:scale-[1.01] transition-transform duration-300">
        @if($badge)
            <span class="absolute top-2.5 right-2.5 bg-brand-brown/90 text-brand-yellow border border-brand-yellow/40 text-[10px] font-black uppercase px-2.5 py-0.5 rounded-full shadow">
                {{ $badge }}
            </span>
        @endif
    </a>
    <figcaption class="px-4 py-2.5 border-t border-white/10 bg-white/5 flex items-center justify-between gap-2">
        <span class="text-xs text-white/90 font-semibold leading-snug">{{ $caption }}</span>
        <span class="text-[10px] text-brand-yellow font-bold shrink-0 opacity-80 group-hover:opacity-100">Ampliar &#8599;</span>
    </figcaption>
</figure>
