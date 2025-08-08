@extends('layouts.home.app')

@section('title', 'Home')

@section('content')

    <!-- Sidebar -->
    @include('home.src.sidebar')

    <!-- Mobile overlay -->
    <div class="sidebar-overlay d-lg-none" onclick="toggleSidebar()"></div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        @include('home.src.topbar')

        <!-- Content Area -->
        <div class="content-area">
            <!-- Explorer Tab -->
            @include('home.src.explorer-tab')

            <!-- Library Tab -->
            @include('home.src.library-tab')

            <!-- History Tab -->
            @include('home.src.history-tab')

            {{-- <!-- Settings Tab -->
        @include('home.src.settings-tab') --}}
        </div>
    </div>

@endsection
