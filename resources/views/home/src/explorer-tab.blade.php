<div class="tab-content active" id="explorer-content">
    <div class="mb-10 lg:mb-12">
        <h2 class="text-3xl lg:text-4xl font-extrabold text-white tracking-tight flex items-center gap-3">
            <i class="fas fa-compass text-indigo-400"></i> Explorer
        </h2>
        <p class="text-gray-400 mt-2 text-sm lg:text-base">Discover top trending manhwa and brand new releases</p>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-4 lg:gap-6" id="manhwaGrid">
        @forelse($library as $manhwa)
            <x-manhwa-card :manhwa="$manhwa" :isFavorite="in_array($manhwa->id, $favorites)" :inHistory="in_array($manhwa->id, $history)" />
        @empty
            <div class="col-span-full flex flex-col items-center justify-center py-20 px-4 text-center bg-white/5 border border-white/5 rounded-3xl backdrop-blur-sm">
                <div class="w-24 h-24 mb-6 rounded-full bg-indigo-500/10 flex items-center justify-center">
                    <i class="fas fa-book-open text-4xl text-indigo-500/50"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">No Manhwa Found</h3>
                <p class="text-indigo-200/60 max-w-md">There are currently no manhwa available in the database.</p>
            </div>
        @endforelse
    </div>
</div>
