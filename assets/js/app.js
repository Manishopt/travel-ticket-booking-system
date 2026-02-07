/**
 * Travel Booking System - JavaScript
 * Vanilla JS for form enhancements and interactions
 */

(function() {
    'use strict';
    
    /**
     * Initialize on DOM ready
     */
    document.addEventListener('DOMContentLoaded', function() {
        // Form validation enhancement
        enhanceFormValidation();
        
        // Add smooth scrolling
        addSmoothScrolling();
        
        // Initialize mobile menu (if needed in future)
        // initMobileMenu();
    });
    
    /**
     * Enhance form validation with better UX
     */
    function enhanceFormValidation() {
        const forms = document.querySelectorAll('form');
        
        forms.forEach(function(form) {
            form.addEventListener('submit', function(e) {
                // Check if form has required fields
                const requiredFields = form.querySelectorAll('[required]');
                let isValid = true;
                
                requiredFields.forEach(function(field) {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('error');
                    } else {
                        field.classList.remove('error');
                    }
                });
                
                // Additional email validation
                const emailFields = form.querySelectorAll('input[type="email"]');
                emailFields.forEach(function(field) {
                    if (field.value && !isValidEmail(field.value)) {
                        isValid = false;
                        field.classList.add('error');
                        showError(field, 'Please enter a valid email address');
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                }
            });
            
            // Remove error class on input
            const inputs = form.querySelectorAll('input, textarea, select');
            inputs.forEach(function(input) {
                input.addEventListener('input', function() {
                    this.classList.remove('error');
                    removeError(this);
                });
            });
        });
    }
    
    /**
     * Validate email format
     */
    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    /**
     * Show error message for a field
     */
    function showError(field, message) {
        // Remove existing error message
        removeError(field);
        
        // Create error element
        const errorDiv = document.createElement('div');
        errorDiv.className = 'field-error';
        errorDiv.style.color = '#ef4444';
        errorDiv.style.fontSize = '0.875rem';
        errorDiv.style.marginTop = '0.25rem';
        errorDiv.textContent = message;
        
        // Insert after field
        field.parentNode.insertBefore(errorDiv, field.nextSibling);
    }
    
    /**
     * Remove error message for a field
     */
    function removeError(field) {
        const errorDiv = field.parentNode.querySelector('.field-error');
        if (errorDiv) {
            errorDiv.remove();
        }
    }
    
    /**
     * Add smooth scrolling to anchor links
     */
    function addSmoothScrolling() {
        const links = document.querySelectorAll('a[href^="#"]');
        
        links.forEach(function(link) {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href === '#') return;
                
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }
    
    /**
     * Format currency input (optional enhancement)
     */
    function formatCurrencyInput(input) {
        input.addEventListener('blur', function() {
            if (this.value) {
                const value = parseInt(this.value.replace(/[^0-9]/g, ''));
                if (!isNaN(value)) {
                    this.value = value.toLocaleString('en-IN');
                }
            }
        });
        
        input.addEventListener('focus', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }
    
    /**
     * Confirm before form submission (for destructive actions)
     */
    window.confirmAction = function(message) {
        return confirm(message || 'Are you sure you want to proceed?');
    };
    
    /**
     * Show loading state on form submission
     */
    function showLoadingState(form) {
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Processing...';
        }
    }
    
})();
