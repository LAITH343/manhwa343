@extends('layouts.manhwa.app')

@props([
    'id',
    'name',
    'description' => null,
    'status' => null,
    'author' => null,
    'artist' => null,
    'genres' => null,
    'rating' => null,
    'chapters' => [],
    'resume_ch' => null,
    'fav' => false,
])

@section('title', $name)

@section('content')
    <!-- Background Blur Effect -->
    <div class="fixed inset-0 z-0 pointer-events-none opacity-20">
        <div class="absolute inset-0 bg-gradient-to-b from-[#0b0f19]/50 to-[#0b0f19]"></div>
        <img src="/api/content/{{ $id }}/banner" class="w-full h-full object-cover blur-3xl scale-110" alt="">
    </div>

    <!-- Top Navigation -->
    <nav class="sticky top-0 z-[100] backdrop-blur-xl bg-[#0b0f19]/80 border-b border-white/5 py-4 px-6 flex items-center justify-between">
        <a href="javascript:history.back()" class="flex items-center gap-2 text-gray-400 hover:text-white transition-colors group">
            <div class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center group-hover:bg-white/10 transition-colors">
                <i class="fas fa-arrow-left"></i>
            </div>
            <span class="font-medium hidden sm:block">Back</span>
        </a>
        <a href="/" class="text-xl font-black bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent tracking-tight flex items-center gap-2">
            <i class="fas fa-book-open text-indigo-400"></i> Manhwa343
        </a>
    </nav>

    <!-- Main Container -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
        <!-- Manhwa Header -->
        <div class="flex flex-col md:flex-row gap-8 lg:gap-12 bg-[#161c2d]/80 backdrop-blur-md border border-white/5 p-6 lg:p-8 rounded-3xl shadow-2xl">
            <!-- Cover Image -->
            <div class="w-full md:w-64 lg:w-80 flex-shrink-0 relative group">
                <div class="aspect-[3/4] rounded-2xl overflow-hidden shadow-2xl relative">
                    <img src="/api/content/{{ $id }}/banner" alt="{{ $name }}" class="w-full h-full object-cover">
                    <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black/80 to-transparent"></div>
                    <button class="absolute bottom-4 right-4 w-12 h-12 flex items-center justify-center rounded-full backdrop-blur-md shadow-lg transition-all duration-300 hover:scale-110 {{ $fav ? 'bg-rose-500 text-white shadow-rose-500/50' : 'bg-black/50 text-white hover:bg-rose-500 hover:shadow-rose-500/50' }}" id="favBtn" onclick="toggleFavorite('{{ $id }}')">
                        <i class="{{ $fav ? 'fas' : 'far' }} fa-heart text-xl" id="favIcon"></i>
                    </button>
                </div>
            </div>

            <!-- Manhwa Info -->
            <div class="flex-1 flex flex-col justify-center">
                <h1 class="text-3xl lg:text-5xl font-extrabold text-white mb-6 tracking-tight">{{ $name }}</h1>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-6 mb-8">
                    <div>
                        <span class="block text-xs uppercase tracking-wider text-indigo-300/60 font-semibold mb-1">Status</span>
                        <span class="text-gray-200 font-medium bg-white/5 px-3 py-1 rounded-lg inline-block">{{ $status ?? 'Unknown' }}</span>
                    </div>
                    <div>
                        <span class="block text-xs uppercase tracking-wider text-indigo-300/60 font-semibold mb-1">Author</span>
                        <span class="text-gray-200 font-medium">{{ $author ?? 'Unknown' }}</span>
                    </div>
                    <div>
                        <span class="block text-xs uppercase tracking-wider text-indigo-300/60 font-semibold mb-1">Artist</span>
                        <span class="text-gray-200 font-medium">{{ $artist ?? 'Unknown' }}</span>
                    </div>
                    <div class="col-span-2 sm:col-span-3">
                        <span class="block text-xs uppercase tracking-wider text-indigo-300/60 font-semibold mb-1">Genres</span>
                        <div class="flex flex-wrap gap-2">
                            @foreach(explode(',', $genres) as $genre)
                                <span class="bg-indigo-500/10 text-indigo-300 border border-indigo-500/20 px-3 py-1 rounded-full text-sm font-medium">{{ trim($genre) }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <span class="block text-xs uppercase tracking-wider text-indigo-300/60 font-semibold mb-1">Rating</span>
                        <span class="text-amber-400 font-bold flex items-center gap-1"><i class="fas fa-star"></i> {{ $rating ?? 'N/A' }}/5</span>
                    </div>
                </div>

                @if ($description && $description !== 'unknown')
                    <div class="mb-8 cursor-pointer relative group" onclick="toggleDescription()">
                        <span class="block text-xs uppercase tracking-wider text-indigo-300/60 font-semibold mb-2">Synopsis</span>
                        <p class="text-gray-300 leading-relaxed text-sm md:text-base line-clamp-3 group-hover:line-clamp-none transition-all duration-300 relative z-10" id="descText">
                            {{ $description }}
                        </p>
                        <div class="absolute bottom-0 left-0 w-full h-8 bg-gradient-to-t from-[#161c2d] to-transparent group-hover:opacity-0 transition-opacity"></div>
                    </div>
                @endif

                <div class="flex flex-wrap items-center gap-4 mt-auto">
                    @php
                        $firstChapter = !empty($chapters) ? end($chapters)['chapter_number'] : null;
                    @endphp

                    @if($firstChapter)
                        <a href="{{ route('reader', ['manhwa' => $id, 'chapter' => $firstChapter]) }}" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3.5 px-8 rounded-xl shadow-lg shadow-indigo-500/30 transition-all duration-200 flex items-center justify-center gap-3 w-full sm:w-auto hover:-translate-y-1">
                            <i class="fas fa-play"></i> Start Reading
                        </a>
                    @else
                        <button disabled class="bg-gray-700 text-gray-400 font-bold py-3.5 px-8 rounded-xl opacity-50 cursor-not-allowed flex items-center justify-center gap-3 w-full sm:w-auto">
                            <i class="fas fa-play"></i> No Chapters
                        </button>
                    @endif

                    @if ($resume_ch != null)
                        <a href="{{ route('reader', ['manhwa' => $id, 'chapter' => $resume_ch]) }}" class="bg-white/10 hover:bg-white/20 text-white font-bold py-3.5 px-8 rounded-xl border border-white/5 transition-all duration-200 flex items-center justify-center gap-3 w-full sm:w-auto top-glow hover:-translate-y-1">
                            <i class="fas fa-bookmark text-indigo-400"></i> Continue Ch. {{ $resume_ch }}
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Chapters Section -->
        <div class="mt-12">
            <div class="flex items-center justify-between mb-8 pb-4 border-b border-white/10">
                <h3 class="text-2xl font-bold text-white flex items-center gap-3">
                    <i class="fas fa-list text-indigo-500"></i>
                    Chapters
                    <span class="bg-indigo-500/20 text-indigo-400 text-sm py-1 px-3 rounded-full ml-2 font-medium">{{ count($chapters) }}</span>
                </h3>
                <button id="sortBtn" onclick="toggleSortOrder()" class="flex items-center gap-2 text-gray-400 hover:text-white transition-colors bg-[#161c2d] border border-white/5 px-4 py-2 rounded-xl text-sm font-medium">
                    <i id="sortIcon" class="fas fa-sort-numeric-down"></i>
                    <span id="sortText">Newest</span>
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4" id="chaptersList">
                @foreach ($chapters as $chapter)
                    <x-chapter-card :manhwa_id="$id" :number="$chapter['chapter_number']" :title="$chapter['title']" :date="$chapter['created_at']" :read="$chapter['is_read']" />
                @endforeach
            </div>
        </div>
    </div>
@endsection
