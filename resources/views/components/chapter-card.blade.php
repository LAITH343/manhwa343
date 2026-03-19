@props(['manhwa_id', 'number', 'title' => null, 'date', 'read' => false])

<div class="group flex items-center justify-between p-4 mb-3 rounded-2xl bg-[#161c2d] border border-white/5 hover:bg-[#1a2035] hover:border-indigo-500/30 transition-all duration-300 cursor-pointer {{ $read ? 'opacity-50 hover:opacity-100' : '' }}" onclick="readChapter('{{ $manhwa_id }}', {{ $number }})">
    <div class="flex items-center gap-4">
        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-[#0b0f19] text-gray-400 font-bold group-hover:text-indigo-400 group-hover:bg-indigo-500/10 transition-colors shadow-inner">
            {{ $number }}
        </div>
        <div>
            <h5 class="font-semibold text-gray-200 group-hover:text-white transition-colors text-sm sm:text-base">{{ $title ?? 'Chapter ' . $number }}</h5>
            <p class="text-[11px] sm:text-xs text-indigo-300/60 mt-0.5 font-medium tracking-wide uppercase">{{ \Carbon\Carbon::parse($date)->format('M d, Y') }}</p>
        </div>
    </div>
    <div class="ml-4 flex-shrink-0">
        @if($read)
            <i class="fas fa-check-circle text-indigo-500/70 text-lg"></i>
        @else
            <i class="fas fa-circle text-white/5 group-hover:text-indigo-400/30 transition-colors text-lg"></i>
        @endif
    </div>
</div>
