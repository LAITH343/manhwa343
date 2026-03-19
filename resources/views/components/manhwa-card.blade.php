@props(['manhwa', 'isFavorite' => false, 'inHistory' => false])

<a href="{{ route('manhwa', ['manhwa' => $manhwa->id]) }}" class="group relative flex flex-col bg-[#161c2d]/80 backdrop-blur-md border border-white/5 rounded-3xl overflow-hidden hover:-translate-y-2 hover:shadow-2xl hover:shadow-indigo-500/30 transition-all duration-300">
    <div class="relative aspect-[3/4] w-full overflow-hidden bg-[#0b0f19]">
        <img src="/api/content/{{ $manhwa->id }}/banner" alt="{{ $manhwa->title }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
        
        <div class="absolute inset-x-0 bottom-0 h-2/3 bg-gradient-to-t from-[#0b0f19] via-[#0b0f19]/60 to-transparent"></div>
        <div class="absolute inset-0 bg-indigo-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300 mix-blend-overlay"></div>
        
        <!-- Top Tags -->
        <div class="absolute top-3 inset-x-3 flex justify-between items-start">
            <div class="flex flex-col gap-2">
                @if($inHistory)
                    <span class="bg-cyan-500/90 backdrop-blur-md text-white text-[10px] font-black uppercase tracking-widest px-2.5 py-1 rounded-full shadow-lg shadow-cyan-500/30 border border-white/10">Read</span>
                @endif
                @if(strtolower($manhwa->status ?? '') == 'ongoing')
                    <span class="bg-indigo-500/90 backdrop-blur-md text-white text-[10px] font-black uppercase tracking-widest px-2.5 py-1 rounded-full shadow-lg shadow-indigo-500/30 border border-white/10">Ongoing</span>
                @endif
            </div>
            
            <button onclick="event.preventDefault(); toggleFav(event, '{{ $manhwa->id }}', this)" class="w-10 h-10 flex items-center justify-center rounded-full backdrop-blur-md shadow-lg transition-all duration-300 z-10 border border-white/10 {{ $isFavorite ? 'bg-rose-500/90 text-white shadow-rose-500/40' : 'bg-black/50 text-white/70 hover:bg-rose-500/90 hover:text-white hover:shadow-rose-500/40' }}">
                <i class="{{ $isFavorite ? 'fas' : 'far' }} fa-heart text-sm"></i>
            </button>
        </div>

        <!-- Meta Info -->
        <div class="absolute bottom-0 inset-x-0 p-5 transform translate-y-1 group-hover:translate-y-0 transition-transform duration-300">
            <h3 class="text-xl font-bold text-white leading-tight mb-1.5 line-clamp-2 drop-shadow-lg group-hover:text-indigo-300 transition-colors">{{ $manhwa->title }}</h3>
            @if(isset($manhwa->genres))
                <p class="text-[11px] text-indigo-300/80 font-medium line-clamp-1 drop-shadow-md uppercase tracking-wider">{{ str_replace(',', ' • ', $manhwa->genres) }}</p>
            @endif
        </div>
    </div>
</a>
