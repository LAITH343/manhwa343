@extends('layouts.reader.app')

@props(['name', 'chapter_num', 'chapter_name', 'total_chapters'])

@section('title', $name)
@section('chapter-name', content: $chapter_name)

@extends('layouts.reader.app')

@props(['name', 'manhwa_id', 'chapter_num', 'chapter_name', 'total_chapters', 'images' => []])

@section('title', $name)
@section('chapter-name', content: $chapter_name)

@section('content')
    <!-- Pass PHP variables to JS for progress bar tracking -->
    <script>
        window.MANHWA_ID = "{{ $manhwa_id }}";
        window.CURRENT_CHAPTER = parseInt("{{ $chapter_num }}");
        window.TOTAL_CHAPTERS = parseInt("{{ $total_chapters }}");
        window.TOTAL_PAGES = parseInt("{{ count($images) }}");
    </script>

    <!-- Header Navigation -->
    <nav class="fixed top-0 inset-x-0 z-[100] backdrop-blur-xl bg-[#05070a]/90 border-b border-white/5 py-3 px-4 transition-transform duration-300" id="readerNav">
        <div class="max-w-screen-2xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
            <!-- Left: Back & Info -->
            <div class="flex items-center gap-4 w-full md:w-auto justify-between md:justify-start">
                <a href="{{ route('manhwa', ['manhwa' => $manhwa_id]) }}" class="flex flex-shrink-0 items-center justify-center w-10 h-10 rounded-full bg-white/5 hover:bg-white/10 text-gray-300 hover:text-white transition-colors">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div class="flex flex-col truncate flex-1 min-w-0">
                    <div class="text-xs font-bold text-indigo-400 uppercase tracking-widest truncate">{{ $name }}</div>
                    <div class="text-sm sm:text-base font-semibold text-gray-100 truncate">
                        Chapter {{ $chapter_num }} @isset($chapter_name)<span class="text-gray-400 font-normal ml-1">- {{ $chapter_name }}</span>@endif
                    </div>
                </div>
                <button class="md:hidden flex-shrink-0 w-10 h-10 rounded-full bg-white/5 text-gray-400" onclick="toggleSettings()">
                    <i class="fas fa-cog"></i>
                </button>
            </div>

            <!-- Center: Progress Bar -->
            <div class="w-full md:max-w-md hidden md:flex flex-col gap-2 flex-1" id="progressContainer">
                <div class="flex justify-between text-xs font-semibold text-gray-400">
                    <span>Progress</span>
                    <span><span id="currentPage">1</span> / <span id="totalPages">{{ count($images) }}</span></span>
                </div>
                <div class="h-2 w-full bg-[#161c2d] rounded-full overflow-hidden relative">
                    <div class="absolute top-0 left-0 h-full bg-gradient-to-r from-indigo-500 to-purple-500 transition-all duration-300" id="progressFill" style="width: 0%"></div>
                    <div class="absolute inset-0 flex cursor-pointer" id="progressSegments" onclick="jumpToPage(event)"></div>
                </div>
            </div>

            <!-- Right: Controls -->
            <div class="flex items-center justify-end gap-2 w-full md:w-auto">
                <a href="{{ $chapter_num > 1 ? route('reader', ['manhwa' => $manhwa_id, 'chapter' => $chapter_num - 1]) : '#' }}" class="flex-1 md:flex-none flex items-center justify-center gap-2 h-10 px-4 rounded-xl bg-[#161c2d] hover:bg-[#1a2035] border border-white/5 text-gray-300 hover:text-white transition-colors {{ $chapter_num <= 1 ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' }}" title="Previous Chapter">
                    <i class="fas fa-chevron-left"></i>
                    <span class="md:hidden">Prev</span>
                </a>
                <button class="hidden md:flex items-center justify-center w-10 h-10 rounded-xl bg-[#161c2d] hover:bg-[#1a2035] border border-white/5 text-gray-300 hover:text-white transition-colors" onclick="toggleSettings()" title="Settings">
                    <i class="fas fa-cog"></i>
                </button>
                <a href="{{ $chapter_num < $total_chapters ? route('reader', ['manhwa' => $manhwa_id, 'chapter' => $chapter_num + 1]) : '#' }}" class="flex-1 md:flex-none flex items-center justify-center gap-2 h-10 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-500/20 transition-all {{ $chapter_num >= $total_chapters ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' }}" title="Next Chapter">
                    <span class="md:hidden">Next</span>
                    <i class="fas fa-chevron-right"></i>
                </a>
            </div>
            
            <!-- Mobile Progress -->
            <div class="w-full md:hidden flex items-center gap-4 text-xs font-semibold text-gray-400 mt-2">
                <div class="flex-1 h-1.5 bg-[#161c2d] rounded-full overflow-hidden relative" onclick="jumpToPage(event)">
                    <div class="absolute top-0 left-0 h-full bg-gradient-to-r from-indigo-500 to-purple-500 transition-all duration-300" id="mobileProgressFill" style="width: 0%"></div>
                </div>
                <span class="flex-shrink-0"><span id="mobileCurrentPage">1</span> / <span id="mobileTotalPages">{{ count($images) }}</span></span>
            </div>
        </div>
    </nav>

    <!-- Settings Panel -->
    <div class="fixed top-[120px] md:top-[80px] right-4 md:right-8 w-64 md:w-80 bg-[#161c2d]/95 backdrop-blur-2xl border border-white/10 p-6 rounded-2xl shadow-2xl z-50 transform transition-all hidden" id="settingsPanel">
        <h4 class="text-white font-bold mb-4 uppercase text-xs tracking-wider opacity-70">Reader Settings</h4>
        <div class="space-y-6">
            <div class="settings-item flex justify-between items-center gap-4">
                <div class="text-sm text-gray-300 font-medium">Width</div>
                <input type="range" class="flex-1 accent-indigo-500 h-1 bg-gray-700 rounded-lg appearance-none cursor-pointer" id="widthSlider" min="400" max="1000" value="800" onchange="adjustWidth(this.value)">
            </div>
            <div class="settings-item flex justify-between items-center gap-4">
                <div class="text-sm text-gray-300 font-medium">Gap</div>
                <input type="range" class="flex-1 accent-indigo-500 h-1 bg-gray-700 rounded-lg appearance-none cursor-pointer" id="gapSlider" min="0" max="20" value="0" onchange="adjustGap(this.value)">
            </div>
            <div class="settings-item flex justify-between items-center gap-4">
                <div class="text-sm text-gray-300 font-medium">Brightness</div>
                <input type="range" class="flex-1 accent-indigo-500 h-1 bg-gray-700 rounded-lg appearance-none cursor-pointer" id="brightnessSlider" min="50" max="150" value="100" onchange="adjustBrightness(this.value)">
            </div>
            <div class="settings-item flex justify-between items-center border-t border-white/5 pt-4">
                <div class="text-sm text-gray-300 font-medium">Progress Bar</div>
                <button class="bg-white/5 hover:bg-white/10 border border-white/10 px-3 py-1.5 rounded-lg text-xs font-semibold text-white transition-colors flex items-center gap-2" id="progressToggle" onclick="toggleProgressBar()">
                    <i class="fas fa-eye" id="progressToggleIcon"></i>
                    <span id="progressToggleText">Hide</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Reader Container -->
    <div class="pt-[140px] md:pt-[100px] pb-12 px-4 min-h-screen flex flex-col items-center justify-start w-full" id="readerContainer">
        
        <!-- Chapter Images (SSR) -->
        <div class="flex flex-col items-center w-full max-w-[800px] mx-auto transition-all" id="chapterImages">
            @forelse($images as $index => $image)
                <img src="/api/content/{{ $manhwa_id }}/{{ $chapter_num }}/{{ $image }}" alt="Page {{ $index + 1 }}" data-page="{{ $index + 1 }}" loading="lazy" class="w-full h-auto object-contain rounded-lg mb-[var(--image-gap,0px)] shadow-lg chapter-image transition-all duration-300" onerror="this.onerror=null; this.src='/api/content/{{ $manhwa_id }}/{{ $chapter_num }}/{{ $image }}';">
            @empty
                <div class="w-full py-20 text-center text-rose-400 bg-rose-500/10 rounded-2xl border border-rose-500/20">
                    <i class="fas fa-exclamation-triangle text-4xl mb-4"></i>
                    <h3 class="text-xl font-bold text-white mb-2">No Images Found</h3>
                    <p class="text-rose-300">This chapter appears to be empty or failed to load.</p>
                </div>
            @endforelse
        </div>

        <!-- Chapter Navigation -->
        <div class="mt-16 w-full max-w-[800px] bg-[#161c2d] border border-white/5 p-8 rounded-3xl shadow-xl flex flex-col items-center" id="chapterNavigation">
            <h3 class="text-2xl font-black text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400 mb-8">Chapter Complete!</h3>
            <div class="flex flex-col sm:flex-row gap-4 w-full">
                <a href="{{ $chapter_num > 1 ? route('reader', ['manhwa' => $manhwa_id, 'chapter' => $chapter_num - 1]) : '#' }}" class="flex-1 bg-white/5 hover:bg-white/10 text-white font-semibold py-4 rounded-xl transition-all border border-white/5 flex items-center justify-center gap-2 {{ $chapter_num <= 1 ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' }}">
                    <i class="fas fa-chevron-left"></i> Previous
                </a>
                <a href="{{ route('manhwa', ['manhwa' => $manhwa_id]) }}" class="flex-1 bg-white/5 hover:bg-white/10 text-white font-semibold py-4 rounded-xl transition-all border border-white/5 flex items-center justify-center gap-2">
                    <i class="fas fa-list"></i> Chapters
                </a>
                <a href="{{ $chapter_num < $total_chapters ? route('reader', ['manhwa' => $manhwa_id, 'chapter' => $chapter_num + 1]) : '#' }}" class="flex-1 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-4 rounded-xl shadow-lg shadow-indigo-500/20 transition-all flex items-center justify-center gap-2 {{ $chapter_num >= $total_chapters ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' }}">
                    Next <i class="fas fa-chevron-right"></i>
                </a>
            </div>
        </div>
    </div>
@endsection
