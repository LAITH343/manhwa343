import { showMessage } from './app.js';

let currentTab = 'explorer';
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

document.addEventListener('DOMContentLoaded', function() {
    initializeNavigation();
    initializeSearch();
});

function initializeNavigation() {
    const navLinks = document.querySelectorAll('.nav-link[data-tab]');
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const tab = this.getAttribute('data-tab');
            switchTab(tab);
        });
    });
}

function switchTab(tab) {
    document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
    });
    
    const activeLink = document.querySelector(`[data-tab="${tab}"]`);
    if(activeLink) activeLink.classList.add('active');
    
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
        content.classList.remove('active');
    });
    
    const activeContent = document.getElementById(`${tab}-content`);
    if(activeContent) {
        activeContent.classList.remove('hidden');
        activeContent.classList.add('active');
    }
    
    currentTab = tab;
    
    const searchInput = document.getElementById('searchInput');
    if (searchInput && searchInput.value.trim()) {
        filterCurrentTab(searchInput.value.trim());
    }
}

function initializeSearch() {
    const searchInput = document.getElementById('searchInput');
    const searchClear = document.querySelector('.search-clear');
    
    if(!searchInput || !searchClear) return;

    searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        if (query) {
            searchClear.style.display = 'block';
            filterCurrentTab(query);
        } else {
            searchClear.style.display = 'none';
            showAll();
        }
    });
}

function clearSearch() {
    const searchInput = document.getElementById('searchInput');
    if(searchInput) searchInput.value = '';
    
    const searchClear = document.querySelector('.search-clear');
    if(searchClear) searchClear.style.display = 'none';
    
    showAll();
}

function filterCurrentTab(query) {
    let selector;
    switch(currentTab) {
        case 'explorer':
            selector = '#manhwaGrid > a';
            break;
        case 'library':
            selector = '#favGrid > a';
            break;
        case 'history':
            selector = '#historyGrid > a';
            break;
        default:
            return;
    }
    
    const cards = document.querySelectorAll(selector);
    cards.forEach(card => {
        const title = card.querySelector('h3') ? card.querySelector('h3').textContent.toLowerCase() : '';
        const subtitle = card.querySelector('p') ? card.querySelector('p').textContent.toLowerCase() : '';
        const searchText = (title + ' ' + subtitle).toLowerCase();
        
        if (searchText.includes(query.toLowerCase())) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}

function showAll() {
    const grids = ['manhwa', 'fav', 'history'];

    grids.forEach(grid => {
        const cards = document.querySelectorAll(`#${grid}Grid > a`);
        cards.forEach(card => {
            card.style.display = 'flex';
        });
    });
}

function filterManhwa(query) {
    filterCurrentTab(query);
}

function showAllManhwa() {
    showAll();
}

async function toggleFav(event, manhwaId, btnElement) {
    // Prevent default anchor behaviour (since cards are now <a>)
    event.preventDefault();
    event.stopPropagation();
    
    const icon = btnElement.querySelector('i');
    const isFavorited = btnElement.classList.contains('bg-rose-500/90');
    
    // Optimistic UI updates
    if (isFavorited) {
        btnElement.classList.remove('bg-rose-500/90', 'shadow-rose-500/40');
        btnElement.classList.add('bg-black/50', 'text-white/70');
        icon.classList.remove('fas');
        icon.classList.add('far');
    } else {
        btnElement.classList.add('bg-rose-500/90', 'shadow-rose-500/40', 'text-white');
        btnElement.classList.remove('bg-black/50', 'text-white/70');
        icon.classList.remove('far');
        icon.classList.add('fas');
    }

    try {
        const response = await fetch('/api/favorites', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ 
                manhwa_id: manhwaId,
                action: isFavorited ? 'remove' : 'add'
            })
        });
        
        if (!response.ok) {
            throw new Error('Failed to update favorite');
        }
        
    } catch (error) {
        console.error('Error updating favorite:', error);
        showMessage('error', 'Failed to update favorite. Please try again.', 'API Error');
        
        // Revert UI on failure
        if (isFavorited) {
            btnElement.classList.add('bg-rose-500/90', 'shadow-rose-500/40', 'text-white');
            btnElement.classList.remove('bg-black/50', 'text-white/70');
            icon.classList.remove('far');
            icon.classList.add('fas');
        } else {
            btnElement.classList.remove('bg-rose-500/90', 'shadow-rose-500/40');
            btnElement.classList.add('bg-black/50', 'text-white/70');
            icon.classList.remove('fas');
            icon.classList.add('far');
        }
    }
}

function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    
    if(sidebar) sidebar.classList.toggle('active');
    if(overlay) overlay.classList.toggle('active');
}

function logout() {
    if (confirm('Are you sure you want to logout?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/logout';
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = csrfToken;
        
        form.appendChild(csrfInput);
        document.body.appendChild(form);
        form.submit();
    }
}

Object.assign(window, {
    switchTab,
    clearSearch,
    filterManhwa,
    showAllManhwa,
    toggleFav,
    toggleSidebar,
    logout
});