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
    <!-- Top Navigation -->
    <nav class="top-nav">
        <div class="nav-content">
            <a href="#" class="back-btn" onclick="goBackToParent()">
                <i class="fas fa-arrow-left"></i>
                Back
            </a>
            <a href="#" class="brand">
                <i class="fas fa-book-open"></i>
                Manhwa343
            </a>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="main-container">
        <!-- Manhwa Header -->
        <div class="manhwa-header">
            <div class="manhwa-cover">
                <img src="/api/content/{{ $id }}/banner" alt="{{ $name }}" class="cover-image">
                <div class="fav-overlay">
                    <button class="fav-btn {{ $fav ? 'favorited' : '' }}" id="favBtn"
                        onclick="toggleFavorite('{{ $id }}')">
                        <i class="{{ $fav ? 'fas' : 'far' }} fa-heart" id="favIcon"></i>
                    </button>
                </div>
            </div>

            <div class="manhwa-info">
                <h1 class="manhwa-title">{{ $name }}</h1>

                <div class="manhwa-meta">
                    <div class="meta-item">
                        <span class="meta-label">Status:</span>
                        <span class="meta-value">{{ $status ?? 'unknown' }}</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Author:</span>
                        <span class="meta-value">{{ $author ?? 'unknown' }}</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Artist:</span>
                        <span class="meta-value">{{ $artist ?? 'unknown' }}</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Genres:</span>
                        <span class="meta-value">{{ $genres }}</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Rating:</span>
                        <span class="meta-value">⭐ {{ $rating ?? 'unknown' }}/5 </span>
                    </div>
                </div>

                @if ($description && $description !== 'unknown')
                    <div class="manhwa-description" onclick="toggleDescription()" style="cursor: pointer;">
                        <p class="description-text" id="descText">
                            {{ $description }}
                        </p>
                    </div>
                @endif

                <div class="action-buttons">
                    @php
                        $firstChapter = !empty($chapters) ? end($chapters)['chapter_number'] : null;
                    @endphp

                    <button class="btn btn-primary"
                        onclick="startReading('{{ $id }}', {{ $firstChapter ? $firstChapter : 'null' }})">
                        <i class="fas fa-play me-2"></i>
                        Start Reading
                    </button>

                    @if ($resume_ch != null)
                        <button class="btn btn-outline-light"
                            onclick="continueReading('{{ $id }}', {{ $resume_ch }})">
                            <i class="fas fa-bookmark me-2"></i>
                            Continue Ch. {{ $resume_ch }}
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Chapters Section -->
        <div class="chapters-section">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-list"></i>
                    Chapters
                    <span class="chapter-count">{{ count($chapters) }}</span>
                </h3>
                <button id="sortBtn" onclick="toggleSortOrder()" class="sort-btn" title="Sort: Newest First">
                    <i id="sortIcon" class="fas fa-sort-numeric-down"></i>
                    <span id="sortText" class="sort-text">Newest</span>
                </button>
            </div>

            <div class="chapters-list" id="chaptersList">
                @foreach ($chapters as $chapter)
                    <x-chapter-card :manhwa_id="$id" :number="$chapter['chapter_number']" :title="$chapter['title']" :date="$chapter['created_at']"
                        :read="$chapter['is_read']" />
                @endforeach
            </div>
        </div>
    </div>
@endsection
