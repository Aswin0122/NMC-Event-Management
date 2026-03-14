// NMC Events - JavaScript

document.addEventListener('DOMContentLoaded', function() {
    
    // Validation Functions
    function validateEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }
    
    function validatePhone(phone) {
        return /^[0-9]{10,15}$/.test(phone.replace(/[^0-9]/g, ''));
    }
    
    function validatePassword(password) {
        return password.length >= 6;
    }
    
    // Show/Hide Error
    function showError(input, message) {
        const formGroup = input.closest('.mb-3') || input.closest('.form-group');
        let errorDiv = formGroup.querySelector('.invalid-feedback');
        if (!errorDiv) {
            errorDiv = document.createElement('div');
            errorDiv.className = 'invalid-feedback';
            formGroup.appendChild(errorDiv);
        }
        errorDiv.textContent = message;
        input.classList.add('is-invalid');
    }
    
    function clearError(input) {
        const formGroup = input.closest('.mb-3') || input.closest('.form-group');
        const errorDiv = formGroup.querySelector('.invalid-feedback');
        if (errorDiv) errorDiv.remove();
        input.classList.remove('is-invalid');
    }
    
    // Registration Form
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            let isValid = true;
            const name = document.getElementById('name');
            const email = document.getElementById('email');
            const phone = document.getElementById('phone');
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');
            
            if (name.value.trim() === '') { showError(name, 'Please enter your name'); isValid = false; } 
            else clearError(name);
            
            if (email.value.trim() === '') { showError(email, 'Please enter your email'); isValid = false; }
            else if (!validateEmail(email.value)) { showError(email, 'Please enter a valid email'); isValid = false; }
            else clearError(email);
            
            if (phone.value.trim() === '') { showError(phone, 'Please enter your phone'); isValid = false; }
            else if (!validatePhone(phone.value)) { showError(phone, 'Please enter a valid phone'); isValid = false; }
            else clearError(phone);
            
            if (password.value === '') { showError(password, 'Please enter a password'); isValid = false; }
            else if (!validatePassword(password.value)) { showError(password, 'Password must be at least 6 characters'); isValid = false; }
            else clearError(password);
            
            if (confirmPassword.value === '') { showError(confirmPassword, 'Please confirm your password'); isValid = false; }
            else if (password.value !== confirmPassword.value) { showError(confirmPassword, 'Passwords do not match'); isValid = false; }
            else clearError(confirmPassword);
            
            if (!isValid) e.preventDefault();
        });
    }
    
    // Login Form
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            let isValid = true;
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            
            if (email.value.trim() === '') { showError(email, 'Please enter your email'); isValid = false; }
            else if (!validateEmail(email.value)) { showError(email, 'Please enter a valid email'); isValid = false; }
            else clearError(email);
            
            if (password.value === '') { showError(password, 'Please enter your password'); isValid = false; }
            else clearError(password);
            
            if (!isValid) e.preventDefault();
        });
    }
    
    // Auto-hide alerts
    document.querySelectorAll('.alert').forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function() { alert.remove(); }, 500);
        }, 5000);
    });
    
    // Delete confirmation
    document.querySelectorAll('.btn-delete').forEach(function(button) {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this?')) {
                e.preventDefault();
            }
        });
    });
    
    // Image preview
    const eventImageInput = document.getElementById('event_image');
    if (eventImageInput) {
        eventImageInput.addEventListener('change', function() {
            const preview = document.getElementById('image_preview');
            if (preview && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.add('visible');
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    }
    
    // Event registration
    const registerEventBtn = document.getElementById('registerEventBtn');
    if (registerEventBtn) {
        registerEventBtn.addEventListener('click', function() {
            const eventId = this.getAttribute('data-event-id');
            fetch('register-event.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'event_id=' + eventId
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                if (data.success) {
                    registerEventBtn.disabled = true;
                    registerEventBtn.textContent = 'Registered';
                }
            });
        });
    }
});
