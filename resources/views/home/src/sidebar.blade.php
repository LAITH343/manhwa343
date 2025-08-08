<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="brand">
            <i class="fas fa-book-open me-2"></i>
            <span>Manhwa343</span>
        </div>
        <button class="sidebar-toggle d-lg-none" onclick="toggleSidebar()">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <nav class="sidebar-nav">
        <ul class="nav-list">
            <li class="nav-item">
                <a href="#explorer" class="nav-link active" data-tab="explorer">
                    <i class="fas fa-compass"></i>
                    <span>Explorer</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#library" class="nav-link" data-tab="library">
                    <i class="fas fa-heart"></i>
                    <span>Library</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#history" class="nav-link" data-tab="history">
                    <i class="fas fa-history"></i>
                    <span>History</span>
                </a>
            </li>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <ul class="nav-list">
            {{-- <li class="nav-item">
                <a href="#settings" class="nav-link" data-tab="settings">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </li> --}}
            <li class="nav-item">
                <a href="#logout" class="nav-link logout-btn" onclick="logout()">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>
</div>
