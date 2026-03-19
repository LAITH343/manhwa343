const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

let bufferSize = 5;
let progressBarVisible = true;
let chapterCompletedSent = false;
let lastScrollTop = 0;
let scrollTimeout;

document.addEventListener('DOMContentLoaded', function() {
    setupProgressBar();
    setupKeyboardNavigation();
    setupNavigationAutoHide();
    setupSettingsPanel();
    setupCursorAutoHide();
    setupScrollTracking();
    
    // Automatically jump to top
    window.scrollTo(0, 0);
});

async function markChapterCompleted() {
    // If we've already sent it, or window globals aren't defined
    if (!window.MANHWA_ID || !window.CURRENT_CHAPTER || chapterCompletedSent) return;
    
    chapterCompletedSent = true;
    
    try {        
        const response = await fetch(`/api/manhwa/${window.MANHWA_ID}/${window.CURRENT_CHAPTER}/completed`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                manhwa_id: window.MANHWA_ID,
                chapter_number: window.CURRENT_CHAPTER,
                completed_at: new Date().toISOString()
            })
        });
        
        if (response.ok) {
            console.log(`Chapter ${window.CURRENT_CHAPTER} marked as completed`);
        } else {
            console.warn(`Failed to mark chapter as completed: ${response.status}`);
            chapterCompletedSent = false;
        }
    } catch (error) {
        console.warn('Error marking chapter as completed:', error);
        chapterCompletedSent = false;
    }
}

function setupNavigationAutoHide() {
    const navBar = document.getElementById('readerNav');
    if(!navBar) return;
    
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
}

function setupProgressBar() {
    const progressSegments = document.getElementById('progressSegments');
    if (!progressSegments || !window.TOTAL_PAGES) return;
    
    progressSegments.innerHTML = '';
    
    for (let i = 0; i < window.TOTAL_PAGES; i++) {
        const segment = document.createElement('div');
        segment.className = 'flex-1 h-full border-r border-black/20 cursor-pointer hover:bg-white/20 transition-colors z-10';
        segment.dataset.page = i + 1;
        segment.addEventListener('click', () => jumpToPage(i + 1));
        progressSegments.appendChild(segment);
    }
    
    updateProgressBar(1);
}

function updateProgressBar(currentPage) {
    const progressFill = document.getElementById('progressFill');
    const segments = document.querySelectorAll('.progress-segment');
    
    if(!window.TOTAL_PAGES) return;

    const progress = (currentPage / window.TOTAL_PAGES) * 100;
    if(progressFill) progressFill.style.width = progress + '%';
    
    const pageText = document.getElementById('currentPage');
    if (pageText) pageText.textContent = currentPage;

    segments.forEach((segment, index) => {
        if (index < currentPage) {
            segment.classList.add('bg-transparent');
        } else {
            segment.classList.remove('bg-transparent');
        }
    });
}

function jumpToPage(pageNumber) {
    if(!window.TOTAL_PAGES) return;
    
    if (pageNumber >= 1 && pageNumber <= window.TOTAL_PAGES) {
        const targetImage = document.querySelector(`[data-page="${pageNumber}"]`);
        if (targetImage) {
            targetImage.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } else {
            const estimatedPosition = ((pageNumber - 1) / window.TOTAL_PAGES) * document.documentElement.scrollHeight;
            window.scrollTo({ top: estimatedPosition, behavior: 'smooth' });
        }
    }
}

function toggleProgressBar() {
    const progressContainer = document.getElementById('progressContainer');
    const toggleIcon = document.getElementById('progressToggleIcon');
    const toggleText = document.getElementById('progressToggleText');
    
    progressBarVisible = !progressBarVisible;
    
    if(!progressContainer) return;

    if (progressBarVisible) {
        progressContainer.classList.remove('hidden');
        if(toggleIcon) toggleIcon.className = 'fas fa-eye';
        if(toggleText) toggleText.textContent = 'Hide';
    } else {
        progressContainer.classList.add('hidden');
        if(toggleIcon) toggleIcon.className = 'fas fa-eye-slash';
        if(toggleText) toggleText.textContent = 'Show';
    }
    
    localStorage.setItem('progressBarVisible', progressBarVisible);
}

function setupScrollTracking() {
    function updatePageFromScroll() {
        const images = document.querySelectorAll('.chapter-image');
        let closestDistance = Infinity;
        let visiblePage = 1;

        const centerY = window.innerHeight / 2;

        images.forEach((img, index) => {
            const rect = img.getBoundingClientRect();
            const imgCenter = rect.top + rect.height / 2;
            const distance = Math.abs(centerY - imgCenter);

            if (distance < closestDistance) {
                closestDistance = distance;
                visiblePage = index + 1;
            }
        });

        updateProgressBar(visiblePage);
    }

    window.addEventListener('scroll', () => {
        updatePageFromScroll();
        checkCompletion();
    });
}

let completionCheckTimeout;

function checkCompletion() {
    const now = Date.now();
    
    if (completionCheckTimeout) {
        clearTimeout(completionCheckTimeout);
    }
    
    completionCheckTimeout = setTimeout(async () => {
        if (!chapterCompletedSent) {
            const scrollTop = window.pageYOffset;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            
            // handle case where docHeight might be 0
            if(docHeight <= 0) {
                 await markChapterCompleted();
                 return;
            }
            
            const scrollPercent = (scrollTop / docHeight) * 100;
            if (scrollPercent >= 95) {
                await markChapterCompleted();
            }
        }
    }, 500);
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
}

function previousChapter() {
    if (window.CURRENT_CHAPTER && window.CURRENT_CHAPTER > 1) {
        window.location.href = `/${window.MANHWA_ID}/${window.CURRENT_CHAPTER - 1}`;
    }
}

function nextChapter() {
    if (window.CURRENT_CHAPTER && window.TOTAL_CHAPTERS && window.CURRENT_CHAPTER < window.TOTAL_CHAPTERS) {
        window.location.href = `/${window.MANHWA_ID}/${window.CURRENT_CHAPTER + 1}`;
    }
}

function toggleSettings() {
    const settingsPanel = document.getElementById('settingsPanel');
    if(!settingsPanel) return;
    const isVisible = settingsPanel.style.display !== 'none' && !settingsPanel.classList.contains('hidden');
    
    if (isVisible) {
        settingsPanel.classList.add('hidden');
        settingsPanel.style.display = 'none';
    } else {
        settingsPanel.classList.remove('hidden');
        settingsPanel.style.display = 'block';
    }
}

function adjustWidth(value) {
    const chapterImages = document.getElementById('chapterImages');
    const chapterNavigation = document.getElementById('chapterNavigation');
    if(chapterImages) chapterImages.style.maxWidth = value + 'px';
    if(chapterNavigation) chapterNavigation.style.maxWidth = value + 'px';
    
    localStorage.setItem('readerWidth', value);
}

function adjustGap(value) {
    document.documentElement.style.setProperty('--image-gap', value + 'px');
    localStorage.setItem('imageGap', value);
}

function adjustBrightness(value) {
    // Also adjust inline brightness for new images
    document.documentElement.style.setProperty('--image-brightness', value + '%');
    
    const images = document.querySelectorAll('.chapter-image');
    images.forEach(img => {
        img.style.filter = `brightness(${value}%)`;
    });
    
    localStorage.setItem('imageBrightness', value);
}

function setupSettingsPanel() {
    const savedWidth = localStorage.getItem('readerWidth');
    const savedGap = localStorage.getItem('imageGap');
    const savedBrightness = localStorage.getItem('imageBrightness');
    const savedProgressVisible = localStorage.getItem('progressBarVisible');
    
    if (savedWidth) {
        const sw = document.getElementById('widthSlider');
        if(sw) sw.value = savedWidth;
        adjustWidth(savedWidth);
    }
    
    if (savedGap) {
        const sg = document.getElementById('gapSlider');
        if(sg) sg.value = savedGap;
        adjustGap(savedGap);
    }
    
    if (savedBrightness) {
        const sb = document.getElementById('brightnessSlider');
        if(sb) sb.value = savedBrightness;
        adjustBrightness(savedBrightness);
    }
    
    if (savedProgressVisible !== null) {
        progressBarVisible = savedProgressVisible === 'true';
        if (!progressBarVisible) toggleProgressBar();
    }
    
    document.addEventListener('click', (e) => {
        const settingsPanel = document.getElementById('settingsPanel');
        const settingsBtn = e.target.closest('[onclick*="toggleSettings"]');
        
        if (settingsPanel && !settingsPanel.contains(e.target) && !settingsBtn) {
            settingsPanel.classList.add('hidden');
            settingsPanel.style.display = 'none';
        }
    });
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

Object.assign(window, {
    toggleSettings,
    adjustWidth,
    adjustGap,
    adjustBrightness,
    toggleProgressBar,
    previousChapter,
    nextChapter,
    jumpToPage
});