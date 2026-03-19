<div class="tab-content hidden" id="history-content">
    <div class="mb-10 lg:mb-12">
        <h2 class="text-3xl lg:text-4xl font-extrabold text-white tracking-tight flex items-center gap-3">
            <i class="fas fa-history text-cyan-400"></i> History
        </h2>
        <p class="text-gray-400 mt-2 text-sm lg:text-base">Continue reading where you left off</p>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-4 lg:gap-6" id="historyGrid">
        @php $hasHistory = false; @endphp
        @foreach($library as $manhwa)
            @if(in_array($manhwa->id, $history))
                @php $hasHistory = true; @endphp
                <x-manhwa-card :manhwa="$manhwa" :isFavorite="in_array($manhwa->id, $favorites)" :inHistory="true" />
            @endif
        @endforeach
        
        @if(!$hasHistory)
            <div class="col-span-full flex flex-col items-center justify-center py-20 px-4 text-center bg-[#161c2d]/50 border border-white/5 rounded-3xl backdrop-blur-sm">
                <div class="w-24 h-24 mb-6 rounded-full bg-cyan-500/10 flex items-center justify-center shadow-inner">
                    <i class="fas fa-history text-4xl text-cyan-500/40"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">No reading history</h3>
                <p class="text-indigo-200/60 max-w-md">You haven't read any chapters yet. Dive into a story!</p>
                <button onclick="switchTab('explorer')" class="mt-8 px-8 py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl transition-all shadow-lg shadow-indigo-500/20 hover:-translate-y-1">Find Something to Read</button>
            </div>
        @endif
    </div>
</div>