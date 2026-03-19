<aside class="fixed left-0 top-0 h-screen w-[280px] bg-[#0d121f]/90 backdrop-blur-xl border-r border-white/5 flex flex-col z-[1000] transition-transform duration-300 ease-[cubic-bezier(0.4,0,0.2,1)] -translate-x-full lg:translate-x-0" id="sidebar">
    <div class="px-6 py-8 flex items-center justify-between">
        <div class="text-2xl font-black bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent tracking-tight flex items-center gap-3">
            <i class="fas fa-book-open text-indigo-400"></i>
            <span>Manhwa343</span>
        </div>
        <button class="lg:hidden text-gray-400 hover:text-white transition bg-white/5 rounded-full p-2" onclick="toggleSidebar()">
            <i class="fas fa-times text-xl"></i>
        </button>
    </div>

    <nav class="flex-1 px-4 mt-4">
        <p class="px-4 text-xs font-bold text-gray-500 uppercase tracking-wider mb-4">Menu</p>
        <ul class="space-y-1">
            <li>
                <a href="#explorer" class="nav-link active flex items-center gap-4 px-4 py-3.5 rounded-xl text-gray-400 font-medium transition-all duration-200" data-tab="explorer">
                    <i class="fas fa-compass text-lg w-6 text-center"></i>
                    <span>Explorer</span>
                </a>
            </li>
            <li>
                <a href="#library" class="nav-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-gray-400 font-medium transition-all duration-200" data-tab="library">
                    <i class="fas fa-heart text-lg w-6 text-center"></i>
                    <span>Library</span>
                </a>
            </li>
            <li>
                <a href="#history" class="nav-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-gray-400 font-medium transition-all duration-200" data-tab="history">
                    <i class="fas fa-history text-lg w-6 text-center"></i>
                    <span>History</span>
                </a>
            </li>
        </ul>
    </nav>

    <div class="p-6">
        <a href="#logout" class="flex items-center justify-center gap-3 px-4 py-3 rounded-xl font-medium bg-red-500/10 text-red-500 hover:bg-red-500/20 transition-all duration-200 w-full" onclick="logout()">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>
</aside>
