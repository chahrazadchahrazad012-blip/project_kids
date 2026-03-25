/**
 * Fun Classes - Main JavaScript File
 * Interactive functionality for the educational platform
 */

// DOM Content Loaded Event
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

/**
 * Initialize the application
 */
function initializeApp() {
    // Add fade-in animation to cards
    animateCards();
    
    // Initialize form validation
    initializeFormValidation();
    
    // Initialize progress tracking
    initializeProgressTracking();
    
    // Initialize age-group specific features
    initializeAgeGroupFeatures();
}

/**
 * Animate cards on page load
 */
function animateCards() {
    const cards = document.querySelectorAll('.card, .course-card, .stat-card');
    
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
}

/**
 * Form validation functionality
 */
function initializeFormValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
        
        // Real-time validation
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
        });
    });
}

/**
 * Validate individual form field
 * @param {HTMLElement} field 
 */
function validateField(field) {
    const value = field.value.trim();
    const fieldName = field.name;
    let isValid = true;
    let message = '';
    
    // Remove existing error styling
    field.classList.remove('error');
    removeErrorMessage(field);
    
    // Required field validation
    if (field.hasAttribute('required') && !value) {
        isValid = false;
        message = 'This field is required';
    }
    
    // Email validation
    if (fieldName === 'email' && value) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            isValid = false;
            message = 'Please enter a valid email address';
        }
    }
    
    // Password validation
    if (fieldName === 'password' && value) {
        if (value.length < 6) {
            isValid = false;
            message = 'Password must be at least 6 characters long';
        }
    }
    
    // Username validation
    if (fieldName === 'username' && value) {
        const usernameRegex = /^[a-zA-Z0-9_]{3,20}$/;
        if (!usernameRegex.test(value)) {
            isValid = false;
            message = 'Username must be 3-20 characters (letters, numbers, underscore only)';
        }
    }
    
    if (!isValid) {
        showFieldError(field, message);
    }
    
    return isValid;
}

/**
 * Validate entire form
 * @param {HTMLFormElement} form 
 */
function validateForm(form) {
    const fields = form.querySelectorAll('input[required], select[required], textarea[required]');
    let isFormValid = true;
    
    fields.forEach(field => {
        if (!validateField(field)) {
            isFormValid = false;
        }
    });
    
    return isFormValid;
}

/**
 * Show field error message
 * @param {HTMLElement} field 
 * @param {string} message 
 */
function showFieldError(field, message) {
    field.classList.add('error');
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'field-error';
    errorDiv.textContent = message;
    errorDiv.style.color = '#e74c3c';
    errorDiv.style.fontSize = '0.9rem';
    errorDiv.style.marginTop = '0.25rem';
    
    field.parentNode.appendChild(errorDiv);
}

/**
 * Remove error message from field
 * @param {HTMLElement} field 
 */
function removeErrorMessage(field) {
    const errorDiv = field.parentNode.querySelector('.field-error');
    if (errorDiv) {
        errorDiv.remove();
    }
}

/**
 * Initialize progress tracking features
 */
function initializeProgressTracking() {
    // Animate progress bars
    const progressBars = document.querySelectorAll('.progress-fill');
    
    progressBars.forEach(bar => {
        const targetWidth = bar.getAttribute('data-progress') || '0';
        bar.style.width = '0%';
        
        setTimeout(() => {
            bar.style.width = targetWidth + '%';
        }, 500);
    });
    
    // Exercise completion tracking
    const exerciseButtons = document.querySelectorAll('.complete-exercise');
    exerciseButtons.forEach(button => {
        button.addEventListener('click', function() {
            completeExercise(this);
        });
    });
}

/**
 * Handle exercise completion
 * @param {HTMLElement} button 
 */
function completeExercise(button) {
    const exerciseId = button.getAttribute('data-exercise-id');
    const courseId = button.getAttribute('data-course-id');
    
    // Show loading state
    button.disabled = true;
    button.textContent = 'Completing...';
    
    // Simulate API call (replace with actual AJAX call)
    setTimeout(() => {
        button.textContent = 'Completed!';
        button.classList.add('btn-success');
        
        // Update progress bar if exists
        updateProgressBar();
        
        // Show success message
        showNotification('Exercise completed successfully!', 'success');
    }, 1000);
}

/**
 * Update progress bar
 */
function updateProgressBar() {
    const progressBar = document.querySelector('.progress-fill');
    if (progressBar) {
        const currentProgress = parseInt(progressBar.style.width) || 0;
        const newProgress = Math.min(currentProgress + 10, 100);
        progressBar.style.width = newProgress + '%';
    }
}

/**
 * Initialize age-group specific features
 */
function initializeAgeGroupFeatures() {
    const ageGroup = document.body.getAttribute('data-age-group');
    
    if (ageGroup === '6-9') {
        initializeKidsFeatures();
    } else if (ageGroup === '10-14') {
        initializeTeenFeatures();
    } else if (ageGroup === '15+') {
        initializeAdultFeatures();
    }
}

/**
 * Features for 6-9 age group
 */
function initializeKidsFeatures() {
    // Add colorful animations
    document.body.classList.add('kids-theme');
    
    // Simple drag and drop for Scratch-like interface
    initializeDragAndDrop();
    
    // Fun sound effects (optional)
    addSoundEffects();
}

/**
 * Features for 10-14 age group
 */
function initializeTeenFeatures() {
    // Code editor enhancements
    initializeCodeEditor();
    
    // Interactive tutorials
    initializeTutorials();
}

/**
 * Features for 15+ age group
 */
function initializeAdultFeatures() {
    // Advanced code editor
    initializeAdvancedEditor();
    
    // Project management features
    initializeProjectFeatures();
}

/**
 * Initialize drag and drop functionality
 */
function initializeDragAndDrop() {
    const draggables = document.querySelectorAll('.draggable');
    const dropZones = document.querySelectorAll('.drop-zone');
    
    draggables.forEach(draggable => {
        draggable.addEventListener('dragstart', function(e) {
            e.dataTransfer.setData('text/plain', this.id);
            this.classList.add('dragging');
        });
        
        draggable.addEventListener('dragend', function() {
            this.classList.remove('dragging');
        });
    });
    
    dropZones.forEach(zone => {
        zone.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('drag-over');
        });
        
        zone.addEventListener('dragleave', function() {
            this.classList.remove('drag-over');
        });
        
        zone.addEventListener('drop', function(e) {
            e.preventDefault();
            const draggedId = e.dataTransfer.getData('text/plain');
            const draggedElement = document.getElementById(draggedId);
            
            if (draggedElement) {
                this.appendChild(draggedElement);
                this.classList.remove('drag-over');
                showNotification('Great job! Block placed successfully!', 'success');
            }
        });
    });
}

/**
 * Add sound effects for kids
 */
function addSoundEffects() {
    // Simple click sounds (implement with Web Audio API if needed)
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('click', function() {
            // Play success sound
            playSound('success');
        });
    });
}

/**
 * Play sound effect
 * @param {string} soundType 
 */
function playSound(soundType) {
    // Web Audio API implementation would go here
    // For now, just a visual feedback
    console.log(`Playing ${soundType} sound`);
}

/**
 * Initialize code editor
 */
function initializeCodeEditor() {
    const codeAreas = document.querySelectorAll('.code-editor');
    
    codeAreas.forEach(area => {
        // Add line numbers
        addLineNumbers(area);
        
        // Syntax highlighting (basic)
        addSyntaxHighlighting(area);
        
        // Auto-indentation
        addAutoIndentation(area);
    });
}

/**
 * Add line numbers to code editor
 * @param {HTMLElement} editor 
 */
function addLineNumbers(editor) {
    const lines = editor.value.split('\n').length;
    const lineNumbers = document.createElement('div');
    lineNumbers.className = 'line-numbers';
    
    for (let i = 1; i <= lines; i++) {
        const lineNumber = document.createElement('div');
        lineNumber.textContent = i;
        lineNumbers.appendChild(lineNumber);
    }
    
    editor.parentNode.insertBefore(lineNumbers, editor);
}

/**
 * Basic syntax highlighting
 * @param {HTMLElement} editor 
 */
function addSyntaxHighlighting(editor) {
    editor.addEventListener('input', function() {
        // Basic keyword highlighting
        let content = this.value;
        content = content.replace(/\b(def|class|if|else|for|while|import|from)\b/g, '<span class="keyword">$1</span>');
        
        // Update display (would need a more sophisticated approach for real implementation)
    });
}

/**
 * Add auto-indentation
 * @param {HTMLElement} editor 
 */
function addAutoIndentation(editor) {
    editor.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            const lines = this.value.substr(0, this.selectionStart).split('\n');
            const currentLine = lines[lines.length - 1];
            const indent = currentLine.match(/^\s*/)[0];
            
            // Add extra indent for certain keywords
            if (currentLine.trim().endsWith(':')) {
                setTimeout(() => {
                    const start = this.selectionStart;
                    this.value = this.value.substr(0, start) + indent + '    ' + this.value.substr(start);
                    this.selectionStart = this.selectionEnd = start + indent.length + 4;
                }, 0);
            }
        }
    });
}

/**
 * Initialize advanced editor features
 */
function initializeAdvancedEditor() {
    // Code completion, error checking, etc.
    initializeCodeEditor();
    
    // Add advanced features like code folding, multiple cursors, etc.
    console.log('Advanced editor features initialized');
}

/**
 * Initialize tutorial system
 */
function initializeTutorials() {
    const tutorialSteps = document.querySelectorAll('.tutorial-step');
    let currentStep = 0;
    
    if (tutorialSteps.length > 0) {
        showTutorialStep(currentStep);
        
        // Next/Previous buttons
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('tutorial-next')) {
                currentStep++;
                if (currentStep < tutorialSteps.length) {
                    showTutorialStep(currentStep);
                } else {
                    completeTutorial();
                }
            }
            
            if (e.target.classList.contains('tutorial-prev')) {
                currentStep--;
                if (currentStep >= 0) {
                    showTutorialStep(currentStep);
                }
            }
        });
    }
}

/**
 * Show specific tutorial step
 * @param {number} stepIndex 
 */
function showTutorialStep(stepIndex) {
    const steps = document.querySelectorAll('.tutorial-step');
    
    steps.forEach((step, index) => {
        if (index === stepIndex) {
            step.style.display = 'block';
            step.classList.add('fade-in');
        } else {
            step.style.display = 'none';
        }
    });
}

/**
 * Complete tutorial
 */
function completeTutorial() {
    showNotification('Tutorial completed! Great job!', 'success');
    // Update progress, unlock next lesson, etc.
}

/**
 * Initialize project management features
 */
function initializeProjectFeatures() {
    // File management, version control integration, etc.
    console.log('Project features initialized');
}

/**
 * Show notification message
 * @param {string} message 
 * @param {string} type 
 */
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} notification`;
    notification.textContent = message;
    notification.style.position = 'fixed';
    notification.style.top = '20px';
    notification.style.right = '20px';
    notification.style.zIndex = '1000';
    notification.style.minWidth = '300px';
    
    document.body.appendChild(notification);
    
    // Auto-remove after 3 seconds
    setTimeout(() => {
        notification.style.opacity = '0';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 3000);
}

/**
 * Utility function to make AJAX requests
 * @param {string} url 
 * @param {object} options 
 */
function makeRequest(url, options = {}) {
    const defaults = {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
        }
    };
    
    const config = { ...defaults, ...options };
    
    return fetch(url, config)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .catch(error => {
            console.error('Request failed:', error);
            showNotification('An error occurred. Please try again.', 'error');
        });
}

// Export functions for use in other scripts
window.FunClasses = {
    showNotification,
    makeRequest,
    validateForm,
    completeExercise,
    updateProgressBar
};