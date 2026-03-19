<div class="sticky top-0 z-[100] backdrop-blur-xl bg-[#0b0f19]/80 border-b border-white/5 py-4 px-4 sm:px-8 flex items-center justify-between lg:justify-end gap-4 shadow-sm shadow-[#00000030]">
    <button class="lg:hidden text-gray-400 hover:text-white transition bg-white/5 rounded-full p-2.5" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>
    
    <div class="w-full max-w-md relative group">
        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 group-focus-within:text-indigo-400 transition-colors duration-200"></i>
        <input type="text" class="w-full bg-[#161c2d] border border-white/10 rounded-full py-2.5 pl-12 pr-10 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500/50 focus:ring-2 focus:ring-indigo-500/20 transition-all duration-300" placeholder="Search series..." id="searchInput">
        <button class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-white transition-colors" onclick="clearSearch()" style="display: none;" id="searchClearBtn">
            <i class="fas fa-times-circle"></i>
        </button>
    </div>
</div>