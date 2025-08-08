const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

let readerData = {
    manhwaId: null,
    manhwaTitle: null,
    currentChapter: null,
    totalChapters: null,
    chapterTitle: null,
    images: []
};

let bufferSize = 5;
let intersectionObserver;
let loadedImages = new Set();
let currentlyLoading = new Set();
let imageCache = new Map();
let currentPage = 1;
let totalPages = 0;
let progressBarVisible = true;
let chapterCompletedSent = false;

let lastScrollTop = 0;
let scrollTimeout;
const navBar = document.querySelector('.reader-nav');

document.addEventListener('DOMContentLoaded', function() {
    extractDataFromURL();
    initializeReader();
});

function extractDataFromURL() {
    const currentURL = window.location.pathname;
    const urlMatch = currentURL.match(/\/([^\/]+)\/(\d+)/);
    
    if (urlMatch) {
        readerData.manhwaId = urlMatch[1];
        readerData.currentChapter = parseInt(urlMatch[2]);
    } else {
        console.error('Could not extract manhwa ID and chapter number from URL');
    }
}

async function loadChapterData() {
    if (!readerData.manhwaId || !readerData.currentChapter) {
        console.error('Missing manhwa ID or chapter number');
        return false;
    }
    
    const loadingSpinner = document.getElementById('loadingSpinner');
    loadingSpinner.style.display = 'flex';
    
    try {
        const response = await fetch(`/api/manhwa/${readerData.manhwaId}/${readerData.currentChapter}/info`);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (data.images && Array.isArray(data.images)) {
            readerData.images = data.images.map((imageName, _) => {
                return `/api/content/${readerData.manhwaId}/${readerData.currentChapter}/${imageName}`;
            });
        } else {
            throw new Error('No images data received from API');
        }
        
        if (data.manhwa_title) {
            readerData.manhwaTitle = data.manhwa_title;
            const manhwaNameEl = document.querySelector('.manhwa-name');
            if (manhwaNameEl) {
                manhwaNameEl.textContent = data.manhwa_title;
            }
        }
        
        if (data.total_chapters) {
            readerData.totalChapters = data.total_chapters;
        }
        
        loadingSpinner.style.display = 'none';
        return true;
        
    } catch (error) {
        console.error('Error loading chapter data:', error);
        loadingSpinner.style.display = 'none';
        
        const chapterImages = document.getElementById('chapterImages');
        chapterImages.innerHTML = `
            <div style="text-align: center; padding: 2rem; color: #ff6b6b;">
                <i class="fas fa-exclamation-triangle" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                <h3>Failed to load chapter</h3>
                <p>Error: ${error.message}</p>
                <button onclick="location.reload()" class="nav-button" style="margin-top: 1rem;">
                    <i class="fas fa-redo"></i> Retry
                </button>
            </div>
        `;
        
        return false;
    }
}

async function markChapterCompleted() {
    if (!readerData.manhwaId || !readerData.currentChapter || chapterCompletedSent) {
        return;
    }
    
    chapterCompletedSent = true;
    
    try {        
        const response = await fetch(`/api/manhwa/${readerData.manhwaId}/${readerData.currentChapter}/completed`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                manhwa_id: readerData.manhwaId,
                chapter_number: readerData.currentChapter,
                completed_at: new Date().toISOString()
            })
        });
        
        if (response.ok) {
            console.log(`Chapter ${readerData.currentChapter} marked as completed`);
        } else {
            console.warn(`Failed to mark chapter as completed: ${response.status}`);
            chapterCompletedSent = false;
        }
    } catch (error) {
        console.warn('Error marking chapter as completed:', error);
        chapterCompletedSent = false;
    }
}

async function initializeReader() {
    const dataLoaded = await loadChapterData();
    
    if (!dataLoaded) {
        return;
    }
    
    totalPages = readerData.images.length;
    updatePageCounter();
    updateNavigationButtons();
    setupProgressBar();
    setupKeyboardNavigation();
    setupIntersectionObserver();
    setupNavigationAutoHide();
    loadChapterImages();
    setupSettingsPanel();
    setupCursorAutoHide();
}

function setupNavigationAutoHide() {
    let ticking = false;
    
    function updateNavigation() {
        const currentScrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTimeout) {
            clearTimeout(scrollTimeout);
        }
        
        if (currentScrollTop > lastScrollTop && currentScrollTop > 100) {
            navBar.style.transform = 'translateY(-100%)';
            navBar.style.opacity = '0';
        } else {
            navBar.style.transform = 'translateY(0)';
            navBar.style.opacity = '1';
        }
        
        lastScrollTop = currentScrollTop <= 0 ? 0 : currentScrollTop;
        ticking = false;
    }
    
    window.addEventListener('scroll', () => {
        if (!ticking) {
            requestAnimationFrame(updateNavigation);
            ticking = true;
        }
    });
    
    navBar.style.transition = 'transform 0.3s ease, opacity 0.3s ease';
}

function setupIntersectionObserver() {
    const options = {
        root: null,
        rootMargin: '200px',
        threshold: 0.1
    };

    intersectionObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const placeholder = entry.target;
                const imageIndex = parseInt(placeholder.dataset.index);
                loadImage(imageIndex, placeholder);
                
                preloadBufferImages(imageIndex);
                
                updateCurrentPage(imageIndex + 1);
            }
        });
    }, options);
}

function setupProgressBar() {
    const progressSegments = document.getElementById('progressSegments');
    const progressFill = document.getElementById('progressFill');
    
    progressSegments.innerHTML = '';
    
    for (let i = 0; i < totalPages; i++) {
        const segment = document.createElement('div');
        segment.className = 'progress-segment';
        segment.dataset.page = i + 1;
        segment.addEventListener('click', () => jumpToPage(i + 1));
        progressSegments.appendChild(segment);
    }
    
    updateProgressBar();
}

function updateProgressBar() {
    const progressFill = document.getElementById('progressFill');
    const segments = document.querySelectorAll('.progress-segment');
    
    const progress = (currentPage / totalPages) * 100;
    progressFill.style.width = progress + '%';
    
    segments.forEach((segment, index) => {
        if (index < currentPage) {
            segment.classList.add('viewed');
        } else {
            segment.classList.remove('viewed');
        }
    });
}

function jumpToPage(pageNumber) {
    if (pageNumber >= 1 && pageNumber <= totalPages) {
        currentPage = pageNumber;
        updatePageCounter();
        updateProgressBar();
        
        const targetImage = document.querySelector(`[data-page="${pageNumber}"]`);
        if (targetImage) {
            targetImage.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } else {
            const estimatedPosition = ((pageNumber - 1) / totalPages) * document.documentElement.scrollHeight;
            window.scrollTo({ top: estimatedPosition, behavior: 'smooth' });
        }
    }
}

function toggleProgressBar() {
    const progressContainer = document.getElementById('progressContainer');
    const toggleIcon = document.getElementById('progressToggleIcon');
    const toggleText = document.getElementById('progressToggleText');
    
    progressBarVisible = !progressBarVisible;
    
    if (progressBarVisible) {
        progressContainer.classList.remove('hidden');
        toggleIcon.className = 'fas fa-eye';
        toggleText.textContent = 'Hide';
    } else {
        progressContainer.classList.add('hidden');
        toggleIcon.className = 'fas fa-eye-slash';
        toggleText.textContent = 'Show';
    }
    
    localStorage.setItem('progressBarVisible', progressBarVisible);
}

function loadChapterImages() {
    const chapterImages = document.getElementById('chapterImages');
    chapterImages.innerHTML = '';
    
    readerData.images.forEach((imageUrl, index) => {
        const placeholder = createImagePlaceholder(index);
        chapterImages.appendChild(placeholder);
        intersectionObserver.observe(placeholder);
    });
    
    setTimeout(() => {
        showChapterNavigation();
    }, 500);
}

function createImagePlaceholder(index) {
    const placeholder = document.createElement('div');
    placeholder.className = 'image-placeholder';
    placeholder.dataset.index = index;
    placeholder.innerHTML = `
        <div style="text-align: center;">
            <i class="fas fa-image"></i>
            <p>Loading page ${index + 1}...</p>
        </div>
    `;
    return placeholder;
}

function loadImage(index, placeholder) {
    if (loadedImages.has(index) || currentlyLoading.has(index)) {
        return;
    }
    
    currentlyLoading.add(index);
    const imageUrl = readerData.images[index];
    
    if (imageCache.has(imageUrl)) {
        replaceWithImage(placeholder, imageCache.get(imageUrl), index);
        currentlyLoading.delete(index);
        return;
    }
    
    const img = new Image();
    
    img.onload = function() {
        imageCache.set(imageUrl, this);
        replaceWithImage(placeholder, this, index);
        loadedImages.add(index);
        currentlyLoading.delete(index);
    };
    
    img.onerror = function() {
        console.error(`Failed to load image at index ${index}: ${imageUrl}`);
        showImageError(placeholder, index);
        currentlyLoading.delete(index);
    };
    
    img.src = imageUrl;
}

function replaceWithImage(placeholder, img, index) {
    const chapterImage = document.createElement('img');
    chapterImage.src = img.src;
    chapterImage.className = 'chapter-image';
    chapterImage.alt = `Page ${index + 1}`;
    chapterImage.style.animationDelay = '0s';
    chapterImage.dataset.page = index + 1;
    
    placeholder.parentNode.replaceChild(chapterImage, placeholder);
    intersectionObserver.unobserve(placeholder);
}

function showImageError(placeholder, index) {
    placeholder.className = 'chapter-image error';
    placeholder.innerHTML = `
        <div style="text-align: center;">
            <i class="fas fa-exclamation-triangle"></i>
            <p>Failed to load page ${index + 1}</p>
            <button onclick="retryImage(${index})" class="nav-button secondary" style="margin-top: 1rem;">
                <i class="fas fa-redo"></i> Retry
            </button>
        </div>
    `;
}

function retryImage(index) {
    const errorElement = document.querySelector(`[data-index="${index}"]`);
    if (errorElement) {
        const newPlaceholder = createImagePlaceholder(index);
        errorElement.parentNode.replaceChild(newPlaceholder, errorElement);
        currentlyLoading.delete(index);
        intersectionObserver.observe(newPlaceholder);
    }
}

function preloadBufferImages(currentIndex) {
    const start = Math.max(0, currentIndex - Math.floor(bufferSize / 2));
    const end = Math.min(readerData.images.length - 1, currentIndex + Math.ceil(bufferSize / 2));
    
    for (let i = start; i <= end; i++) {
        if (!loadedImages.has(i) && !currentlyLoading.has(i)) {
            const placeholder = document.querySelector(`[data-index="${i}"]`);
            if (placeholder) {
                loadImage(i, placeholder);
            }
        }
    }
}

function updateCurrentPage(page) {
    currentPage = page;
    updatePageCounter();
    updateProgressBar();
}

function updatePageCounter() {
    document.getElementById('currentPage').textContent = currentPage;
    document.getElementById('totalPages').textContent = totalPages;
}

function updateNavigationButtons() {
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const prevNavBtn = document.getElementById('prevNavBtn');
    const nextNavBtn = document.getElementById('nextNavBtn');
    
    if (readerData.currentChapter <= 1) {
        if (prevBtn) prevBtn.disabled = true;
        if (prevNavBtn) prevNavBtn.disabled = true;
    }
    
    if (readerData.currentChapter >= readerData.totalChapters) {
        if (nextBtn) nextBtn.disabled = true;
        if (nextNavBtn) nextNavBtn.disabled = true;
    }
}

function setupScrollTracking() {
    function updatePageFromScroll() {
        const images = document.querySelectorAll('.chapter-image[data-page]');
        let closestImage = null;
        let closestDistance = Infinity;

        const centerY = window.innerHeight / 2;

        images.forEach(img => {
            const rect = img.getBoundingClientRect();
            const imgCenter = rect.top + rect.height / 2;
            const distance = Math.abs(centerY - imgCenter);

            if (distance < closestDistance) {
                closestDistance = distance;
                closestImage = img;
            }
        });

        if (closestImage) {
            const visiblePage = parseInt(closestImage.dataset.page);
            updateCurrentPage(visiblePage);
        }
    }

    window.addEventListener('scroll', updatePageFromScroll);
}

function setupKeyboardNavigation() {
    document.addEventListener('keydown', (e) => {
        if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') {
            return;
        }
        
        switch(e.key) {
            case 'ArrowLeft':
            case 'a':
            case 'A':
                e.preventDefault();
                previousChapter();
                break;
            case 'ArrowRight':
            case 'd':
            case 'D':
                e.preventDefault();
                nextChapter();
                break;
            case 'ArrowUp':
            case 'w':
            case 'W':
                e.preventDefault();
                window.scrollBy({top: -200, behavior: 'smooth'});
                break;
            case 'ArrowDown':
            case 's':
            case 'S':
                e.preventDefault();
                window.scrollBy({top: 200, behavior: 'smooth'});
                break;
            case 'Home':
                e.preventDefault();
                window.scrollTo({top: 0, behavior: 'smooth'});
                break;
            case 'End':
                e.preventDefault();
                window.scrollTo({top: document.body.scrollHeight, behavior: 'smooth'});
                break;
            case ' ':
                e.preventDefault();
                window.scrollBy({top: window.innerHeight * 0.8, behavior: 'smooth'});
                break;
            case 'Escape':
                e.preventDefault();
                toggleSettings();
                break;
        }
    });
    
    setupScrollTracking();
}

async function previousChapter() {
    if (readerData.currentChapter > 1) {
        const newChapter = readerData.currentChapter - 1;
        window.location.href = `/${readerData.manhwaId}/${newChapter}`;
    }
}

async function nextChapter() {
    if (readerData.currentChapter < readerData.totalChapters) {
        const newChapter = readerData.currentChapter + 1;
        window.location.href = `/${readerData.manhwaId}/${newChapter}`;
    }
}

function toggleSettings() {
    const settingsPanel = document.getElementById('settingsPanel');
    const isVisible = settingsPanel.style.display !== 'none';
    settingsPanel.style.display = isVisible ? 'none' : 'block';
}

function adjustWidth(value) {
    const readerContainer = document.getElementById('readerContainer');
    readerContainer.style.maxWidth = value + 'px';
    
    localStorage.setItem('readerWidth', value);
}

function adjustGap(value) {
    document.documentElement.style.setProperty('--image-gap', value + 'px');
    
    localStorage.setItem('imageGap', value);
}

function adjustBrightness(value) {
    const images = document.querySelectorAll('.chapter-image');
    images.forEach(img => {
        img.style.filter = `brightness(${value}%)`;
    });
    
    document.documentElement.style.setProperty('--image-brightness', value + '%');
    
    localStorage.setItem('imageBrightness', value);
}

function adjustBufferSize(value) {
    bufferSize = parseInt(value);
    document.getElementById('bufferValue').textContent = value;
    
    localStorage.setItem('bufferSize', value);
}

function setupSettingsPanel() {
    const savedWidth = localStorage.getItem('readerWidth');
    const savedGap = localStorage.getItem('imageGap');
    const savedBrightness = localStorage.getItem('imageBrightness');
    const savedBuffer = localStorage.getItem('bufferSize');
    const savedProgressVisible = localStorage.getItem('progressBarVisible');
    
    if (savedWidth) {
        document.getElementById('widthSlider').value = savedWidth;
        adjustWidth(savedWidth);
    }
    
    if (savedGap) {
        document.getElementById('gapSlider').value = savedGap;
        adjustGap(savedGap);
    }
    
    if (savedBrightness) {
        document.getElementById('brightnessSlider').value = savedBrightness;
        adjustBrightness(savedBrightness);
    }
    
    if (savedBuffer) {
        document.getElementById('bufferSlider').value = savedBuffer;
        adjustBufferSize(savedBuffer);
    }
    
    if (savedProgressVisible !== null) {
        progressBarVisible = savedProgressVisible === 'true';
        if (!progressBarVisible) {
            toggleProgressBar();
        }
    }
    
    document.addEventListener('click', (e) => {
        const settingsPanel = document.getElementById('settingsPanel');
        const settingsBtn = e.target.closest('[onclick*="toggleSettings"]');
        
        if (settingsPanel && !settingsPanel.contains(e.target) && !settingsBtn) {
            settingsPanel.style.display = 'none';
        }
    });
}

function showChapterNavigation() {
    const chapterNavigation = document.getElementById('chapterNavigation');
    const chapterImages = document.getElementById('chapterImages');
    
    if (chapterNavigation) {
        chapterImages.appendChild(chapterNavigation);
        chapterNavigation.style.display = 'block';
    }
}

function setupCursorAutoHide() {
    let cursorTimer;
    
    function hideCursor() {
        document.body.style.cursor = 'none';
        const readerNav = document.querySelector('.reader-nav');
        if (readerNav) {
            readerNav.style.opacity = '0.3';
        }
    }
    
    function showCursor() {
        document.body.style.cursor = 'default';
        const readerNav = document.querySelector('.reader-nav');
        if (readerNav) {
            readerNav.style.opacity = '1';
        }
        clearTimeout(cursorTimer);
        cursorTimer = setTimeout(hideCursor, 3000);
    }
    
    document.addEventListener('mousemove', showCursor);
    document.addEventListener('keydown', showCursor);
    document.addEventListener('scroll', showCursor);
    
    cursorTimer = setTimeout(hideCursor, 3000);
}

window.addEventListener('beforeunload', () => {
    if (intersectionObserver) {
        intersectionObserver.disconnect();
    }
    imageCache.clear();
    loadedImages.clear();
    currentlyLoading.clear();
});

let lastScrollTime = 0;
let completionCheckTimeout;

window.addEventListener('scroll', () => {
    const now = Date.now();
    lastScrollTime = now;
    
    if (completionCheckTimeout) {
        clearTimeout(completionCheckTimeout);
    }
    
    completionCheckTimeout = setTimeout(async () => {
        if (now === lastScrollTime && !chapterCompletedSent) {
            const scrollTop = window.pageYOffset;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const scrollPercent = (scrollTop / docHeight) * 100;
            
            if (scrollPercent >= 95) {
                await markChapterCompleted();
            }
        }
    }, 500);
});

let touchStartX = 0;
let touchStartY = 0;

document.addEventListener('touchstart', (e) => {
    touchStartX = e.touches[0].clientX;
    touchStartY = e.touches[0].clientY;
});

document.addEventListener('touchend', (e) => {
    const touchEndX = e.changedTouches[0].clientX;
    const touchEndY = e.changedTouches[0].clientY;
    
    const deltaX = touchEndX - touchStartX;
    const deltaY = touchEndY - touchStartY;
    
    if (Math.abs(deltaX) > Math.abs(deltaY) && Math.abs(deltaX) > 50) {
        if (deltaX > 0) {
            previousChapter();
        } else {
            nextChapter();
        }
    }
});

function goBackToParent() {
    const url = window.location.pathname;
    const parts = url.split('/');
    if (parts.length > 3) {
        parts.pop(); 
        const newPath = parts.join('/');
        window.location.href = newPath;
    } else {
        history.back();
    }
}

Object.assign(window, {
    toggleSettings,
    adjustWidth,
    adjustGap,
    adjustBrightness,
    adjustBufferSize,
    toggleProgressBar,
    previousChapter,
    nextChapter,
    jumpToPage,
    goBackToParent
});