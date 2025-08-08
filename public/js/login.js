import { showMessage } from './app.js';

const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

function togglePassword() {
    const passwordInput = document.getElementById('password');
    const passwordIcon = document.getElementById('passwordIcon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        passwordIcon.classList.remove('fa-eye');
        passwordIcon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        passwordIcon.classList.remove('fa-eye-slash');
        passwordIcon.classList.add('fa-eye');
    }
}

document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    
    if (!username) {
        document.getElementById('username-alert').style.display = 'block';
        return;
    } else {
        document.getElementById('username-alert').style.display = 'none';
    }
    if (!password) {
        document.getElementById('password-alert').style.display = 'block';
        return;
    } else {
        document.getElementById('password-alert').style.display = 'none';
    }
        
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<div class="spinner"><i class="fas fa-spinner fa-spin me-2"></i></div>Signing In...';
    submitBtn.disabled = true;
    submitBtn.classList.add('btn-loading');
    
    fetch('/verify', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({
            username: username,
            password: password
        })
    })
    .then(async response => {
        if (response.ok) {
            let data = await response.json();
            window.location.href = data.redirect_url;
        } else {
            showMessage('error', 'Login failed! Please check your credentials.', 'API Error');
            
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            submitBtn.classList.remove('btn-loading');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('error', 'An error occurred. Please try again.');
        
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        submitBtn.classList.remove('btn-loading');
    });
});

document.querySelectorAll('.form-control').forEach(input => {
    input.addEventListener('focus', function() {
        this.style.transition = 'transform 0.2s ease';
    });

    input.addEventListener('blur', function() {
    });
    
    let lastTouchEnd = 0;
    input.addEventListener('touchend', function(e) {
        const now = (new Date()).getTime();
        if (now - lastTouchEnd <= 300) {
            e.preventDefault();
        }
        lastTouchEnd = now;
    }, false);
});

document.getElementById('submitBtn').addEventListener('touchend', function(e) {
    e.preventDefault();
    if (!this.disabled) {
        this.click();
    }
});

window.addEventListener('orientationchange', function() {
    setTimeout(function() {
        window.scrollTo(0, 0);
    }, 100);
});

document.addEventListener('touchstart', function() {}, {passive: true});

Object.assign(window, {
    togglePassword,
});