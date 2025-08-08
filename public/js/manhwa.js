import { showMessage } from "./app.js";

const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

let manhwaData = {
    id: null,
    isFavorited: null,
    sortOrder: 'desc' // default to newest first
};

let isExpanded = false;

document.addEventListener('DOMContentLoaded', function() {
    checkCurrentFavoriteStatus();
    
    updateSortButton();

    const descText = document.getElementById('descText');
    if (descText) {
        descText.style.display = '-webkit-box';
        descText.style.webkitBoxOrient = 'vertical';
        descText.style.webkitLineClamp = '2';
        descText.style.overflow = 'hidden';
    }
});

function checkCurrentFavoriteStatus() {
    const favBtn = document.getElementById('favBtn');
    if (favBtn) {
        manhwaData.isFavorited = favBtn.classList.contains('favorited');
    }
}

async function toggleFavorite(manhwaId) {
    if (!manhwaData.id) {
        manhwaData.id = manhwaId;
    }
    
    const currentState = manhwaData.isFavorited;
    
    manhwaData.isFavorited = !currentState;
    updateFavoriteButton();
    
    try {
        const response = await fetch('/api/favorites', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ 
                manhwa_id: manhwaId,
                action: currentState ? 'remove' : 'add'
            })
        });
        
        if (!response.ok) {
            throw new Error('Failed to update favorite');
        }
        
        console.log(`Manhwa ${manhwaData.isFavorited ? 'added to' : 'removed from'} favorites`);
        
    } catch (error) {
        console.error('Error updating favorite:', error);
        
        manhwaData.isFavorited = currentState;
        updateFavoriteButton();
        
        showMessage('error', 'Failed to update favorite status. Please try again.', 'API Error');
    }
}

function updateFavoriteButton() {
    const favBtn = document.getElementById('favBtn');
    const favIcon = document.getElementById('favIcon');
    
    if (!favBtn || !favIcon) return;
    
    if (manhwaData.isFavorited) {
        favBtn.classList.add('favorited');
        favIcon.classList.remove('far');
        favIcon.classList.add('fas');
    } else {
        favBtn.classList.remove('favorited');
        favIcon.classList.remove('fas');
        favIcon.classList.add('far');
    }
}

function readChapter(manhwaId, chapterNum) {
    window.location.href = `/${manhwaId}/${chapterNum}`;
}

function startReading(manhwaId, firstChapterNum) {
    if (firstChapterNum) {
        readChapter(manhwaId, firstChapterNum);
    } else {
        showMessage('info', 'No chapters available');
    }
}

function continueReading(manhwaId, chapterNum) {
    if (chapterNum) {
        readChapter(manhwaId, chapterNum);
    } else {
        showMessage('info', 'No chapters available');
    }
}

function updateSortButton() {
    const sortBtn = document.getElementById('sortBtn');
    const sortIcon = document.getElementById('sortIcon');
    const sortText = document.getElementById('sortText');
    
    if (!sortBtn || !sortIcon) return;
    
    if (manhwaData.sortOrder === 'asc') {
        sortBtn.title = 'Sort: Oldest First';
        sortIcon.className = 'fas fa-sort-numeric-up';
        if (sortText) sortText.textContent = 'Oldest';
    } else {
        sortBtn.title = 'Sort: Newest First';
        sortIcon.className = 'fas fa-sort-numeric-down';
        if (sortText) sortText.textContent = 'Newest';
    }
}

function toggleSortOrder() {
    manhwaData.sortOrder = manhwaData.sortOrder === 'asc' ? 'desc' : 'asc';
    
    const chaptersList = document.getElementById('chaptersList');
    if (!chaptersList) return;
    
    const chapterItems = Array.from(chaptersList.querySelectorAll('.chapter-item'));
    
    const sortedItems = chapterItems.sort((a, b) => {
        const aNum = parseFloat(a.querySelector('.chapter-number').textContent);
        const bNum = parseFloat(b.querySelector('.chapter-number').textContent);
        
        return manhwaData.sortOrder === 'asc' ? aNum - bNum : bNum - aNum;
    });
    
    chaptersList.innerHTML = '';
    sortedItems.forEach(item => {
        chaptersList.appendChild(item);
    });
    
    updateSortButton();
}
        
function toggleDescription() {
    const descText = document.getElementById('descText');
    
    if (!isExpanded) {
        descText.style.webkitLineClamp = 'unset';
        descText.style.overflow = 'visible';
        isExpanded = true;
    } else {
        descText.style.webkitLineClamp = '2';
        descText.style.overflow = 'hidden';
        isExpanded = false;
    }
}

function goBackToParent() {
    window.location.href = '/';
}

Object.assign(window, {
    toggleFavorite,
    startReading,
    continueReading,
    toggleSortOrder,
    goBackToParent,
    toggleDescription,
    readChapter
});