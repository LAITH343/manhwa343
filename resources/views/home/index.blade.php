@extends('layouts.home.app')

@section('title', 'Home')

@section('content')

    <!-- Sidebar -->
    @include('home.src.sidebar')

    <!-- Mobile overlay -->
    <div class="fixed inset-0 bg-[#000000aa] backdrop-blur-sm z-[990] hidden opacity-0 transition-opacity duration-300 sidebar-overlay" onclick="toggleSidebar()"></div>

    <!-- Main Content -->
    <div class="lg:ml-[280px] min-h-screen flex flex-col bg-[#0b0f19] transition-all duration-300">
        <!-- Top Bar -->
        @include('home.src.topbar')

        <!-- Content Area -->
        <div class="flex-1 p-6 sm:p-8 lg:p-10 w-full max-w-screen-2xl mx-auto">
            <!-- Explorer Tab -->
            @include('home.src.explorer-tab')

            <!-- Library Tab -->
            @include('home.src.library-tab')

            <!-- History Tab -->
            @include('home.src.history-tab')
        </div>
    </div>

@endsection
