// Admin Panel JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Mobile sidebar toggle
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const sidebar = document.querySelector('.sidebar');
    
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('open');
        });
    }
    
    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 768 && sidebar && sidebar.classList.contains('open')) {
            if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                sidebar.classList.remove('open');
            }
        }
    });
    
    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
    });
    
    // Real-time validation
    const inputFields = document.querySelectorAll('input, textarea, select');
    inputFields.forEach(field => {
        field.addEventListener('blur', function() {
            validateField(this);
        });
        
        field.addEventListener('input', function() {
            if (this.classList.contains('error')) {
                validateField(this);
            }
        });
    });
    
    // Auto-hide alerts
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.remove();
            }, 300);
        }, 5000);
    });
    
    // Confirm delete actions
    const deleteLinks = document.querySelectorAll('a[href*="delete"]');
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });
    
    // Image preview for file uploads
    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(input => {
        input.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const file = this.files[0];
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    const preview = document.getElementById(this.dataset.previewId);
                    if (preview) {
                        preview.innerHTML = `<img src="${e.target.result}" alt="Preview" style="max-width: 200px; height: auto; border-radius: 4px;">`;
                    }
                };
                
                reader.readAsDataURL(file);
            }
        });
    });
    
    // Character counter for textareas
    const textareas = document.querySelectorAll('textarea[maxlength]');
    textareas.forEach(textarea => {
        const maxLength = textarea.getAttribute('maxlength');
        const counter = document.createElement('div');
        counter.className = 'char-counter';
        counter.style.cssText = 'font-size: 0.8rem; color: #666; text-align: right; margin-top: 0.25rem;';
        
        textarea.parentNode.appendChild(counter);
        
        function updateCounter() {
            const remaining = maxLength - textarea.value.length;
            counter.textContent = `${textarea.value.length}/${maxLength} characters`;
            counter.style.color = remaining < 50 ? '#dc3545' : '#666';
        }
        
        textarea.addEventListener('input', updateCounter);
        updateCounter();
    });
    
    // Auto-save draft functionality
    const postForms = document.querySelectorAll('.post-form');
    postForms.forEach(form => {
        const titleField = form.querySelector('input[name="title"]');
        const contentField = form.querySelector('textarea[name="content"]');
        
        if (titleField && contentField) {
            let saveTimeout;
            
            function autoSave() {
                const data = {
                    title: titleField.value,
                    content: contentField.value,
                    timestamp: new Date().toISOString()
                };
                
                localStorage.setItem('draft_post', JSON.stringify(data));
                showNotification('Draft saved locally', 'info');
            }
            
            [titleField, contentField].forEach(field => {
                field.addEventListener('input', function() {
                    clearTimeout(saveTimeout);
                    saveTimeout = setTimeout(autoSave, 2000);
                });
            });
            
            // Load draft on page load
            const savedDraft = localStorage.getItem('draft_post');
            if (savedDraft && !titleField.value && !contentField.value) {
                try {
                    const draft = JSON.parse(savedDraft);
                    if (confirm('A saved draft was found. Would you like to restore it?')) {
                        titleField.value = draft.title || '';
                        contentField.value = draft.content || '';
                    }
                } catch (e) {
                    console.error('Error loading draft:', e);
                }
            }
            
            // Clear draft on successful form submission
            form.addEventListener('submit', function() {
                localStorage.removeItem('draft_post');
            });
        }
    });
    
    // Table row selection
    const dataTables = document.querySelectorAll('.data-table');
    dataTables.forEach(table => {
        const checkboxes = table.querySelectorAll('input[type="checkbox"]');
        const selectAllCheckbox = table.querySelector('th input[type="checkbox"]');
        
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                checkboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
                updateBulkActions();
            });
        }
        
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', updateBulkActions);
        });
        
        function updateBulkActions() {
            const checkedBoxes = table.querySelectorAll('tbody input[type="checkbox"]:checked');
            const bulkActions = document.querySelector('.bulk-actions');
            
            if (bulkActions) {
                if (checkedBoxes.length > 0) {
                    bulkActions.style.display = 'block';
                    bulkActions.querySelector('.selected-count').textContent = checkedBoxes.length;
                } else {
                    bulkActions.style.display = 'none';
                }
            }
        }
    });
    
    // Search functionality
    const searchInputs = document.querySelectorAll('input[type="search"], input[name="q"]');
    searchInputs.forEach(input => {
        let searchTimeout;
        
        input.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                performSearch(this.value);
            }, 300);
        });
    });
    
    // Statistics refresh
    const refreshStatsBtn = document.querySelector('.refresh-stats');
    if (refreshStatsBtn) {
        refreshStatsBtn.addEventListener('click', function() {
            refreshStatistics();
        });
    }
});

// Helper functions
function validateForm(form) {
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!validateField(field)) {
            isValid = false;
        }
    });
    
    return isValid;
}

function validateField(field) {
    const value = field.value.trim();
    let isValid = true;
    let errorMessage = '';
    
    if (field.hasAttribute('required') && !value) {
        isValid = false;
        errorMessage = 'This field is required';
    } else if (field.type === 'email' && value && !isValidEmail(value)) {
        isValid = false;
        errorMessage = 'Please enter a valid email address';
    } else if (field.name === 'confirm_password') {
        const passwordField = field.form.querySelector('input[name="password"]');
        if (passwordField && passwordField.value !== value) {
            isValid = false;
            errorMessage = 'Passwords do not match';
        }
    } else if (field.type === 'url' && value && !isValidUrl(value)) {
        isValid = false;
        errorMessage = 'Please enter a valid URL';
    }
    
    if (isValid) {
        field.classList.remove('error');
        clearFieldError(field);
    } else {
        field.classList.add('error');
        showFieldError(field, errorMessage);
    }
    
    return isValid;
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function isValidUrl(url) {
    try {
        new URL(url);
        return true;
    } catch {
        return false;
    }
}

function showFieldError(field, message) {
    clearFieldError(field);
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'field-error';
    errorDiv.textContent = message;
    errorDiv.style.cssText = 'color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;';
    
    field.parentNode.appendChild(errorDiv);
}

function clearFieldError(field) {
    const existingError = field.parentNode.querySelector('.field-error');
    if (existingError) {
        existingError.remove();
    }
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? '#d4edda' : type === 'error' ? '#f8d7da' : '#d1ecf1'};
        color: ${type === 'success' ? '#155724' : type === 'error' ? '#721c24' : '#0c5460'};
        padding: 1rem 1.5rem;
        border-radius: 4px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        z-index: 1000;
        max-width: 300px;
        animation: slideIn 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

function performSearch(query) {
    // This would typically make an AJAX request to search the database
    console.log('Searching for:', query);
    // Implementation would depend on your backend search endpoint
}

function refreshStatistics() {
    // This would typically make an AJAX request to refresh dashboard statistics
    showNotification('Statistics refreshed', 'success');
    // Implementation would depend on your backend statistics endpoint
}

// Add CSS for admin-specific styles
const adminStyle = document.createElement('style');
adminStyle.textContent = `
    .field-error {
        display: block;
    }
    
    input.error,
    textarea.error,
    select.error {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.2rem rgba(220,53,69,0.25);
    }
    
    .char-counter {
        font-size: 0.8rem;
        color: #666;
        text-align: right;
        margin-top: 0.25rem;
    }
    
    .bulk-actions {
        display: none;
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 4px;
        margin-bottom: 1rem;
        border: 1px solid #dee2e6;
    }
    
    .bulk-actions.show {
        display: block;
    }
    
    .selected-count {
        font-weight: bold;
        color: #007bff;
    }
    
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
    
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }
        
        .sidebar.open {
            transform: translateX(0);
        }
        
        .sidebar-toggle {
            display: block;
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1001;
            background: #2c3e50;
            color: white;
            border: none;
            padding: 0.5rem;
            border-radius: 4px;
            cursor: pointer;
        }
    }
    
    @media (min-width: 769px) {
        .sidebar-toggle {
            display: none;
        }
    }
`;
document.head.appendChild(adminStyle);

