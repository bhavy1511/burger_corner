// Client-side authentication & Inline Validation
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(inputId + 'Icon');
    if (input.type === "password") {
        input.type = "text";
        icon.classList.replace("fa-eye", "fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.replace("fa-eye-slash", "fa-eye");
    }
}

function showError(fieldId, message) {
    const field = document.getElementById(fieldId);
    field.classList.add('is-invalid');
    let errorDiv = field.closest('.mb-4, .mb-5, .col-md-6').querySelector('.invalid-feedback');
    if (!errorDiv) {
        errorDiv = document.createElement('div');
        errorDiv.className = 'invalid-feedback d-block text-danger small mt-1';
        field.parentNode.appendChild(errorDiv);
    }
    errorDiv.innerText = message;
}

function hideError(fieldId) {
    const field = document.getElementById(fieldId);
    field.classList.remove('is-invalid');
    const errorDiv = field.closest('.mb-4, .mb-5, .col-md-6').querySelector('.invalid-feedback');
    if (errorDiv) {
        errorDiv.innerText = '';
    }
}

// Validation logic for forms
function validateLogin() {
    let isValid = true;
    const email = document.getElementById('email');
    const password = document.getElementById('password');

    if (!email.value.includes('@')) {
        showError('email', 'Please enter a valid email.');
        isValid = false;
    } else {
        hideError('email');
    }

    if (password.value.length < 1) {
        showError('password', 'Password is required.');
        isValid = false;
    } else {
        hideError('password');
    }

    return isValid;
}

function validateRegister() {
    let isValid = true;
    const fields = [
        { id: 'regFirstName', msg: 'First name is required' },
        { id: 'regLastName', msg: 'Last name is required' },
        { id: 'regEmail', msg: 'Enter a valid email', regex: /^[^\s@]+@[^\s@]+\.[^\s@]+$/ },
        { id: 'regPassword', msg: 'Min 8 characters required', min: 8 },
        { id: 'regConfirmPassword', msg: 'Passwords must match', match: 'regPassword' }
    ];

    fields.forEach(field => {
        const el = document.getElementById(field.id);
        if (!el.value.trim()) {
            showError(field.id, field.msg);
            isValid = false;
        } else if (field.regex && !field.regex.test(el.value)) {
            showError(field.id, field.msg);
            isValid = false;
        } else if (field.min && el.value.length < field.min) {
            showError(field.id, field.msg);
            isValid = false;
        } else if (field.match && el.value !== document.getElementById(field.match).value) {
            showError(field.id, field.msg);
            isValid = false;
        } else {
            hideError(field.id);
        }
    });

    return isValid;
}

// Attach real-time listeners
document.addEventListener('DOMContentLoaded', () => {
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('input', () => hideError(input.id));
    });
});
