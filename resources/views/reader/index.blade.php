@extends('layouts.reader.app')

@props(['name', 'chapter_num', 'chapter_name', 'total_chapters'])

@section('title', $name)
@section('chapter-name', content: $chapter_name)

@section('content')
    <!-- Header Navigation -->
    <nav class="reader-nav">
        <div class="nav-content">
            <div class="nav-left">
                <a href="#" class="back-btn" onclick="goBackToParent()">
                    <i class="fas fa-arrow-left"></i>
                    Back
                </a>
                <div class="chapter-info">
                    <div class="manhwa-name">{{ $name }}</div>
                    <div class="chapter-title">{{ $chapter_num }} @isset($chapter_name) - {{ $chapter_name }}
                            @endif
                        </div>
                    </div>
                </div>

                <div class="nav-center">
                    <!-- Progress Bar Container -->
                    <div class="progress-container" id="progressContainer">
                        <div class="progress-info">
                            <span class="progress-text">
                                <span id="currentPage">{{ $chapter_num }}</span> / <span
                                    id="totalPages">{{ $total_chapters }}</span>
                            </span>
                        </div>
                        <div class="progress-track">
                            <div class="progress-fill" id="progressFill"></div>
                            <div class="progress-segments" id="progressSegments">
                                <!-- Segments will be generated here -->
                            </div>
                        </div>
                    </div>
                </div>

                <div class="nav-right">
                    <button class="nav-btn" id="prevBtn" onclick="previousChapter()" title="Previous Chapter">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="nav-btn" onclick="toggleSettings()" title="Settings">
                        <i class="fas fa-cog"></i>
                    </button>
                    <button class="nav-btn" id="nextBtn" onclick="nextChapter()" title="Next Chapter">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </nav>

        <!-- Settings Panel -->
        <div class="settings-panel" id="settingsPanel" style="display: none;">
            <div class="settings-item">
                <div class="settings-label">Width</div>
                <input type="range" class="settings-control" id="widthSlider" min="400" max="1000" value="800"
                    onchange="adjustWidth(this.value)">
            </div>
            <div class="settings-item">
                <div class="settings-label">Gap</div>
                <input type="range" class="settings-control" id="gapSlider" min="0" max="20" value="0"
                    onchange="adjustGap(this.value)">
            </div>
            <div class="settings-item">
                <div class="settings-label">Brightness</div>
                <input type="range" class="settings-control" id="brightnessSlider" min="50" max="150"
                    value="100" onchange="adjustBrightness(this.value)">
            </div>
            <div class="settings-item">
                <div class="settings-label">Buffer Size</div>
                <input type="range" class="settings-control" id="bufferSlider" min="3" max="10" value="5"
                    onchange="adjustBufferSize(this.value)">
                <span class="buffer-value" id="bufferValue">5</span>
            </div>
            <div class="settings-item">
                <div class="settings-label">Progress Bar</div>
                <button class="toggle-btn" id="progressToggle" onclick="toggleProgressBar()">
                    <i class="fas fa-eye" id="progressToggleIcon"></i>
                    <span id="progressToggleText">Hide</span>
                </button>
            </div>
            <!-- <div class="settings-item">
                                                            <div class="settings-label">Resume Position</div>
                                                            <button class="action-btn" onclick="clearResumePosition()">
                                                                <i class="fas fa-trash"></i>
                                                                Clear
                                                            </button>
                                                        </div> -->
        </div>

        <!-- Resume Notification -->
        <!-- <div class="resume-notification" id="resumeNotification" style="display: none;">
                                                        <div class="resume-content">
                                                            <div class="resume-text">
                                                                <i class="fas fa-bookmark"></i>
                                                                <span>Resume from page <span id="resumePage">1</span>?</span>
                                                            </div>
                                                            <div class="resume-actions">
                                                                <button class="resume-btn accept" onclick="resumeReading()">
                                                                    <i class="fas fa-play"></i>
                                                                    Resume
                                                                </button>
                                                                <button class="resume-btn decline" onclick="startFromBeginning()">
                                                                    <i class="fas fa-step-backward"></i>
                                                                    Start Over
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div> -->

        <!-- Reader Container -->
        <div class="reader-container" id="readerContainer">
            <!-- Loading Spinner -->
            <div class="loading-spinner" id="loadingSpinner">
                <div class="spinner"></div>
                <p>Loading images...</p>
            </div>

            <!-- Chapter Images -->
            <div class="chapter-images" id="chapterImages">
                <!-- Images will be loaded dynamically here -->
            </div>

            <!-- End of Chapter Spinner -->
            <div class="loading-spinner" id="endSpinner" style="display: none;">
                <div class="spinner"></div>
                <p>Loading more images...</p>
            </div>

            <!-- Chapter Navigation -->
            <div class="chapter-navigation" id="chapterNavigation" style="display: none;">
                <h3 class="nav-title">Chapter Complete!</h3>
                <div class="nav-buttons">
                    <button class="nav-button secondary" onclick="previousChapter()" id="prevNavBtn">
                        <i class="fas fa-chevron-left"></i>
                        Previous Chapter
                    </button>
                    <a href="javascript:history.back()" class="nav-button secondary">
                        <i class="fas fa-list"></i>
                        Chapter List
                    </a>
                    <button class="nav-button" onclick="nextChapter()" id="nextNavBtn">
                        Next Chapter
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
    @endsection
