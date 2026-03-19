<div class="tab-content hidden" id="library-content">
    <div class="mb-10 lg:mb-12">
        <h2 class="text-3xl lg:text-4xl font-extrabold text-white tracking-tight flex items-center gap-3">
            <i class="fas fa-heart text-rose-500"></i> Library
        </h2>
        <p class="text-gray-400 mt-2 text-sm lg:text-base">Your favorite and saved manhwas</p>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-4 lg:gap-6" id="favGrid">
        @php $hasFavorites = false; @endphp
        @foreach($library as $manhwa)
            @if(in_array($manhwa->id, $favorites))
                @php $hasFavorites = true; @endphp
                <x-manhwa-card :manhwa="$manhwa" :isFavorite="true" :inHistory="in_array($manhwa->id, $history)" />
            @endif
        @endforeach
        
        @if(!$hasFavorites)
            <div class="col-span-full flex flex-col items-center justify-center py-20 px-4 text-center bg-[#161c2d]/50 border border-white/5 rounded-3xl backdrop-blur-sm">
                <div class="w-24 h-24 mb-6 rounded-full bg-rose-500/10 flex items-center justify-center shadow-inner">
                    <i class="fas fa-heart text-4xl text-rose-500/40"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">Your library is empty</h3>
                <p class="text-indigo-200/60 max-w-md">Start exploring and add some manhwas to your collection!</p>
                <button onclick="switchTab('explorer')" class="mt-8 px-8 py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl transition-all shadow-lg shadow-indigo-500/20 hover:-translate-y-1">Explore Now</button>
            </div>
        @endif
    </div>
</div>