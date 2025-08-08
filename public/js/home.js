import { showMessage } from './app.js';

let currentTab = 'explorer';
let favorites = new Set();
let history = new Set();
let manhwaData = {};

const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

document.addEventListener('DOMContentLoaded', function() {
    initializeNavigation();
    initializeSearch();
    loadManhwaData();
    loadUserData();
});

async function loadManhwaData() {
    try {
        const response = await fetch('/api/manhwa', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });
        
        if (!response.ok) {
            throw new Error('Failed to load manhwa data');
        }
        
        const data = await response.json();
        
        if (data.success && data.manhwa && Array.isArray(data.manhwa)) {
            manhwaData = {};
            data.manhwa.forEach(manhwa => {
                manhwaData[manhwa.id] = {
                    title: manhwa.title,
                    image: manhwa.banner_path,
                    genres: manhwa.genres.split(',').map(genre => genre.trim())
                };
            });
            
            populateExplorerGrid();
        } else {
            throw new Error('Invalid data structure received from API');
        }
        
    } catch (error) {
        console.error('Error loading manhwa data:', error);
        showMessage('error', 'Failed to load manhwa data. Please refresh the page.', 'API Error');
    }
}

async function loadUserData() {
    try {
        const response = await fetch('/api/user-data', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });
        
        if (!response.ok) {
            throw new Error('Failed to load user data');
        }
        
        const data = await response.json();
        
        const favoritesArray = data.favorites || [];
        const historyArray = data.history || [];
        
        
        favorites = new Set(favoritesArray);
        history = new Set(historyArray);
                
        if (Object.keys(manhwaData).length > 0) {
            updateLibraryTab();
            updateHistoryTab();
            updateExplorerFavoriteStates();
        } else {
            const checkManhwaData = setInterval(() => {
                if (Object.keys(manhwaData).length > 0) {
                    clearInterval(checkManhwaData);
                    updateLibraryTab();
                    updateHistoryTab();
                    updateExplorerFavoriteStates();
                }
            }, 100);
            
            setTimeout(() => {
                clearInterval(checkManhwaData);
                updateLibraryTab();
                updateHistoryTab();
                updateExplorerFavoriteStates();
            }, 10000);
        }
        
    } catch (error) {
        console.error('Error loading user data:', error);
        showMessage('error', 'Failed to load user data. Please refresh the page.', 'API Error');
    }
}

function populateExplorerGrid() {
    const manhwaGrid = document.getElementById('manhwaGrid');
    manhwaGrid.innerHTML = '';
    
    if (Object.keys(manhwaData).length === 0) {
        manhwaGrid.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-book"></i>
                <h4>No manhwa available</h4>
                <p>Check back later for new releases</p>
            </div>
        `;
        return;
    }
    
    Object.keys(manhwaData).forEach(manhwaId => {
        const data = manhwaData[manhwaId];
        const card = createManhwaCard(manhwaId, data, favorites.has(manhwaId));
        manhwaGrid.appendChild(card);
    });
}

function updateExplorerFavoriteStates() {
    const cards = document.querySelectorAll('#manhwaGrid .manhwa-card');
    
    cards.forEach(card => {
        const favBtn = card.querySelector('.fav-btn');
        if (favBtn) {
            const manhwaId = favBtn.dataset.manhwaId;
            const icon = favBtn.querySelector('i');
            
            
            if (favorites.has(manhwaId)) {
                favBtn.classList.add('favorited');
                icon.classList.remove('far');
                icon.classList.add('fas');
            } else {
                favBtn.classList.remove('favorited');
                icon.classList.remove('fas');
                icon.classList.add('far');
            }
        }
    });
}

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
    document.querySelector(`[data-tab="${tab}"]`).classList.add('active');
    
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.remove('active');
    });
    document.getElementById(`${tab}-content`).classList.add('active');
    
    currentTab = tab;
    
    const searchInput = document.getElementById('searchInput');
    if (searchInput.value.trim()) {
        filterCurrentTab(searchInput.value.trim());
    }
}

function initializeSearch() {
    const searchInput = document.getElementById('searchInput');
    const searchClear = document.querySelector('.search-clear');
    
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
    document.getElementById('searchInput').value = '';
    document.querySelector('.search-clear').style.display = 'none';
    showAll();
}

function filterCurrentTab(query) {
    let selector;
    switch(currentTab) {
        case 'explorer':
            selector = '#manhwaGrid .manhwa-card';
            break;
        case 'library':
            selector = '#libraryGrid .manhwa-card';
            break;
        case 'history':
            selector = '#historyGrid .manhwa-card';
            break;
        default:
            return;
    }
    
    const cards = document.querySelectorAll(selector);
    cards.forEach(card => {
        const title = card.querySelector('.card-title').textContent.toLowerCase();
        const subtitle = card.querySelector('.card-subtitle').textContent.toLowerCase();
        const searchText = (title + ' ' + subtitle).toLowerCase();
        
        if (searchText.includes(query.toLowerCase())) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

function showAll() {
    const grids = ['manhwa', 'library', 'history'];

    grids.forEach(grid => {
        const cards = document.querySelectorAll(`#${grid}Grid .manhwa-card`);
        cards.forEach(card => {
            card.style.display = 'block';
        });
    });
}

function filterManhwa(query) {
    filterCurrentTab(query);
}

function showAllManhwa() {
    showAll();
}

async function openManhwa(manhwaId) {
    history.add(manhwaId);
    
    try {
        await fetch('/api/history', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ 
                manhwa_id: manhwaId,
                action: 'add'
            })
        });
    } catch (error) {
        console.error('Error updating history:', error);
    }
    
    updateHistoryTab();
    window.location.href = `/${manhwaId}`;
}

async function toggleFav(manhwaId) {
    const favBtn = event.target.closest('.fav-btn');
    const icon = favBtn.querySelector('i');
    const wasFavorited = favorites.has(manhwaId);
    
    if (wasFavorited) {
        favorites.delete(manhwaId);
        favBtn.classList.remove('favorited');
        icon.classList.remove('fas');
        icon.classList.add('far');
    } else {
        favorites.add(manhwaId);
        favBtn.classList.add('favorited');
        icon.classList.remove('far');
        icon.classList.add('fas');
    }

    updateLibraryTab();
    updateExplorerFavoriteStates();

    try {
        const response = await fetch('/api/favorites', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ 
                manhwa_id: manhwaId,
                action: wasFavorited ? 'remove' : 'add'
            })
        });
        
        if (!response.ok) {
            throw new Error('Failed to update favorite');
        }
        
    } catch (error) {
        console.error('Error updating favorite:', error);
        showMessage('error', 'Failed to update favorite. Please try again.', 'API Error');
    }
}

function updateLibraryTab() {
    const libraryGrid = document.getElementById('libraryGrid');
    if (!libraryGrid) {
        console.warn('Library grid element not found');
        return;
    }
    
    libraryGrid.innerHTML = '';
    
    if (favorites.size === 0) {
        libraryGrid.innerHTML = `
            <div class="empty-state">
                <h4>No favorites yet</h4>
                <p>Start adding manhwa to your library by clicking the heart icon</p>
            </div>
        `;
        return;
    }
        
    let addedCards = 0;
    favorites.forEach(manhwaId => {
        if (manhwaData[manhwaId]) {
            const card = createManhwaCard(manhwaId, manhwaData[manhwaId], true);
            libraryGrid.appendChild(card);
            addedCards++;
        } else {
            console.warn('Manhwa data not found for favorite:', manhwaId);  
            console.warn('Available keys:', Object.keys(manhwaData));
        }
    });
    
    
    const searchInput = document.getElementById('searchInput');
    if (searchInput && searchInput.value.trim() && currentTab === 'library') {
        filterCurrentTab(searchInput.value.trim());
    }
}

function updateHistoryTab() {
    const historyGrid = document.getElementById('historyGrid');
    if (!historyGrid) {
        console.warn('History grid element not found');
        return;
    }
    
    historyGrid.innerHTML = '';
    
    if (history.size === 0) {
        historyGrid.innerHTML = `
            <div class="empty-state">
                <h4>No reading history</h4>
                <p>Start reading manhwa to see your history here</p>
            </div>
        `;
        return;
    }
        
    const historyArray = Array.from(history).reverse();
    let addedCards = 0;
    historyArray.forEach(manhwaId => {
        if (manhwaData[manhwaId]) {
            const card = createManhwaCard(manhwaId, manhwaData[manhwaId], favorites.has(manhwaId));
            historyGrid.appendChild(card);
            addedCards++;
        } else {
            console.warn('Manhwa data not found for history:', manhwaId); 
            console.warn('Available keys:', Object.keys(manhwaData));
        }
    });
    
    
    const searchInput = document.getElementById('searchInput');
    if (searchInput && searchInput.value.trim() && currentTab === 'history') {
        filterCurrentTab(searchInput.value.trim());
    }
}

function createManhwaCard(manhwaId, data, isFavorited = false) {
    const cardDiv = document.createElement('div');
    cardDiv.className = 'manhwa-card';
    
    cardDiv.dataset.manhwaId = manhwaId;
    
    cardDiv.innerHTML = `
        <div class="card-image">
            <img src="/api/content/${manhwaId}/banner" alt="${escapeHtml(data.title)}" onerror="this.src='/images/placeholder.jpg'">
            <div class="card-overlay">
                <button class="fav-btn ${isFavorited ? 'favorited' : ''}" data-manhwa-id="${manhwaId}">
                    <i class="${isFavorited ? 'fas' : 'far'} fa-heart"></i>
                </button>
            </div>
        </div>
        <div class="card-info">
            <h5 class="card-title">${escapeHtml(data.title)}</h5>
            <p class="card-subtitle">${escapeHtml(data.genres.join(', '))}</p>
        </div>
    `;
    
    cardDiv.addEventListener('click', function(e) {
        if (!e.target.closest('.fav-btn')) {
            openManhwa(manhwaId);
        }
    });
    
    const favBtn = cardDiv.querySelector('.fav-btn');
    favBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        toggleFav(manhwaId);
    });
    
    return cardDiv;
}

function escapeHtml(text) {
    if (!text) return '';
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.toString().replace(/[&<>"']/g, function(m) { return map[m]; });
}

function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    
    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');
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
    openManhwa,
    toggleFav,
    toggleSidebar,
    logout
});