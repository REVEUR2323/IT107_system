// script.js

document.addEventListener('DOMContentLoaded', function() {
    
    // --- Global Utility Functions ---

    // 1. Name/Text Validation Function (Covers most special character/format rules)
    function validateNameInput(input, fieldName) {
        let error = '';
        const value = input.value;
        const errorElement = document.getElementById(input.id + '-error');

        // Rule: All Special characters is not allowed (allowing spaces, hyphens, periods, etc. for names/address)
        if (fieldName.includes('Name') && /[^a-zA-Z\s\.\-\']/.test(value)) {
            error = `${fieldName}: Special characters are not allowed.`;
        }
        
        // Rule: Numbers followed by letters is not allowed
        if (/[0-9][a-zA-Z]/.test(value)) {
            error = `${fieldName}: Numbers followed by letters are not allowed.`;
        }

        // Rule: Double Space
        if (/\s{2,}/.test(value)) {
            error = `${fieldName}: Double space is not allowed.`;
        }

        // Rule: Will not accept all capital letters
        if (value === value.toUpperCase() && value.length > 0 && !/^\d+$/.test(value)) {
            error = `${fieldName}: Will not accept all capital letters.`;
        }
        
        // Rule: Three (3) consecutive input letter not allowed (case-insensitive)
        if (/(\w)\1\1/i.test(value)) {
             error = `${fieldName}: Three (3) consecutive letters (e.g., 'aaa') not allowed.`;
        }

        // Rule: First Letter of your name must start with the capital letters
        const formattedValue = value.split(' ').map(word => 
            word.charAt(0).toUpperCase() + word.slice(1).toLowerCase()
        ).join(' ');

        if (fieldName.includes('Name') && value.length > 0 && value !== formattedValue) {
            error = `${fieldName}: First Letter must be capital, otherwise all letters must be small (Example: Juan Carlo).`;
        }
        
        // Final Display
        if (errorElement) {
            errorElement.textContent = error;
        }
        input.setCustomValidity(error ? 'Invalid' : '');
        return !error;
    }

    // 2. Age Calculation and Legal Age Check (for Registration)
    const birthDateInput = document.getElementById('birth-date');
    const ageInput = document.getElementById('age');

    if (birthDateInput && ageInput) {
        function calculateAge() {
            const birthDate = new Date(birthDateInput.value);
            const errorElement = document.getElementById('age-error');
            const today = new Date();
            
            if (!birthDateInput.value) {
                ageInput.value = '';
                if (errorElement) errorElement.textContent = '';
                return;
            }

            let age = today.getFullYear() - birthDate.getFullYear();
            const m = today.getMonth() - birthDate.getMonth();
            if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }

            ageInput.value = age;

            // Rule: Allow legal age only (Base on age input field)
            if (age < 18) {
                if (errorElement) errorElement.textContent = "Only legal age (18+) is allowed. Your age: " + age;
                birthDateInput.setCustomValidity('Too Young');
            } else {
                if (errorElement) errorElement.textContent = "";
                birthDateInput.setCustomValidity('');
            }
        }
        birthDateInput.addEventListener('change', calculateAge);
        birthDateInput.addEventListener('keyup', calculateAge);
        calculateAge(); 
    }

    // 3. Password Strength Checker
    const passwordInput = document.getElementById('password');
    const passwordStrengthIndicator = document.getElementById('password-strength');

    if (passwordInput && passwordStrengthIndicator) {
        function checkPasswordStrength(password) {
            let strength = 0;
            const message = passwordStrengthIndicator;

            if (password.length >= 8) strength++; // Min Length 8
            if (/[A-Z]/.test(password)) strength++; // Uppercase
            if (/[a-z]/.test(password)) strength++; // Lowercase
            if (/[0-9]/.test(password)) strength++; // Number
            if (/[^A-Za-z0-9]/.test(password)) strength++; // Special character

            message.textContent = '';
            message.style.fontWeight = 'bold';
            message.style.paddingLeft = '5px';

            if (password.length === 0) {
                message.style.backgroundColor = 'transparent';
                message.textContent = '';
                return 'none';
            } else if (strength < 3) {
                message.style.backgroundColor = '#ff4d4d'; // Red
                message.textContent = 'Weak';
                return 'weak';
            } else if (strength < 5) {
                message.style.backgroundColor = '#ffc107'; // Yellow
                message.textContent = 'Medium';
                return 'medium';
            } else {
                message.style.backgroundColor = '#28a745'; // Green
                message.textContent = 'Strong';
                return 'strong';
            }
        }
        passwordInput.addEventListener('keyup', () => checkPasswordStrength(passwordInput.value));
    }
    
    // 4. Password/Re-enter Password Match Check
    const reEnterPassword = document.getElementById('re-enter-password');
    if (passwordInput && reEnterPassword) {
        function checkPasswordMatch() {
            const errorElement = document.getElementById('re-enter-password-error');
            if (passwordInput.value !== reEnterPassword.value) {
                if (errorElement) errorElement.textContent = "Re-enter Password mismatch.";
                reEnterPassword.setCustomValidity('Mismatch');
            } else {
                if (errorElement) errorElement.textContent = "";
                reEnterPassword.setCustomValidity('');
            }
        }
        passwordInput.addEventListener('keyup', checkPasswordMatch);
        reEnterPassword.addEventListener('keyup', checkPasswordMatch);
    }
    
    // 5. Authentication Answer Match Check
    for (let i = 1; i <= 3; i++) {
        const answerInput = document.getElementById(`auth-a${i}`);
        const reAnswerInput = document.getElementById(`auth-a${i}-re`);
        if (answerInput && reAnswerInput) {
             function checkAuthAnswerMatch() {
                const errorElement = document.getElementById(`auth-a${i}-re-error`);
                if (answerInput.value !== reAnswerInput.value) {
                    if (errorElement) errorElement.textContent = "Authentication answer mismatch.";
                    reAnswerInput.setCustomValidity('Mismatch');
                } else {
                    if (errorElement) errorElement.textContent = "";
                    reAnswerInput.setCustomValidity('');
                }
            }
            answerInput.addEventListener('keyup', checkAuthAnswerMatch);
            reAnswerInput.addEventListener('keyup', checkAuthAnswerMatch);
        }
    }

    // 6. Real-time Username Existence Check (Simulated AJAX)
    const usernameInput = document.getElementById('username');
    if (usernameInput) {
        usernameInput.addEventListener('blur', function() {
            const username = usernameInput.value;
            const errorElement = document.getElementById('username-error');

            if (username.length > 0) {
                // --- Start of AJAX check (You must create 'check_username.php' for this) ---
                
                if (!/^[a-zA-Z0-9]+$/.test(username)) {
                    if (errorElement) errorElement.textContent = "Username must contain only numbers or letters.";
                    usernameInput.setCustomValidity('InvalidChars');
                } else {
                    // Placeholder for actual AJAX check:
                    if (errorElement) errorElement.textContent = ""; 
                    usernameInput.setCustomValidity('');
                }
            }
        });
    }

    // 7. Apply General Validation to Name and Address Fields
    const nameFields = [
        { id: 'first-name', name: 'First Name' },
        { id: 'middle-initial', name: 'Middle Initial' },
        { id: 'last-name', name: 'Last Name' },
        { id: 'ext-name', name: 'Extension Name' }
    ];

    const addressFields = [
        { id: 'purok', name: 'Purok/Street' },
        { id: 'barangay', name: 'Barangay' },
        { id: 'city', name: 'Municipal/City' },
        { id: 'province', name: 'Province' },
        { id: 'country', name: 'Country' },
        { id: 'zip-code', name: 'Zip Code' }
    ];

    nameFields.forEach(field => {
        const input = document.getElementById(field.id);
        if (input) {
            input.addEventListener('keyup', () => validateNameInput(input, field.name));
            input.addEventListener('blur', () => validateNameInput(input, field.name));
        }
    });
    
    addressFields.forEach(field => {
        const input = document.getElementById(field.id);
        if (input) {
            input.addEventListener('keyup', () => {
                let error = '';
                if (field.id === 'zip-code') {
                    // Rule: Input number or letters (if input field accept only numbers or letters) - Zip Code is only numbers
                    if (!/^\d+$/.test(input.value)) {
                         error = 'Zip Code must contain only numbers.';
                    }
                } else {
                    // General text validation for addresses
                    validateNameInput(input, field.name);
                }
                
                const errorElement = document.getElementById(input.id + '-error');
                if (errorElement) errorElement.textContent = error;
                input.setCustomValidity(error ? 'Invalid' : '');
            });
            input.addEventListener('blur', () => validateNameInput(input, field.name));
        }
    });

    // --- Login/Global Functionality ---
    
    // 8. Disable Browser Back Button
    function disableBackButton() {
        window.history.pushState(null, "", window.location.href);
        window.onpopstate = function() {
            if (window.history.state !== null) {
                window.history.pushState(null, "", window.location.href);
            }
        };
    }
    window.addEventListener('load', disableBackButton);
    window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
             disableBackButton();
        }
    });

    // 9. Show/Hide Password Toggle
    function setupPasswordToggle(inputId, toggleId) {
        const input = document.getElementById(inputId);
        const toggle = document.getElementById(toggleId);
        
        if (input && toggle) {
            toggle.addEventListener('click', function() {
                if (input.type === 'password') {
                    input.type = 'text';
                    toggle.textContent = 'Hide';
                } else {
                    input.type = 'password';
                    toggle.textContent = 'Show';
                }
            });
        }
    }

    // Apply to Login and Registration pages
    setupPasswordToggle('password', 'show-password-toggle');
    setupPasswordToggle('re-enter-password', 'show-password-toggle-re'); 

    // 10. Placeholder for "Page not Found" link functionality 
    document.querySelectorAll('a[href$=".php"], a[href$=".js"]').forEach(link => {
        // Exclude functional links (login, register, forgot password, home)
        if (link.classList.contains('nav-link') || link.classList.contains('create-account-link') || link.classList.contains('forgot-password')) {
             return;
        }
        
        link.addEventListener('click', function(event) {
            event.preventDefault(); 
            document.body.innerHTML = '<h1>Page not Found</h1><p>The requested resource (PHP or JavaScript code) could not be found.</p>';
            document.title = 'Page not Found';
        });
    });
});