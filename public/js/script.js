/**
 * Job Fair MVC System - Main JavaScript File
 * Handles all frontend interactions and AJAX requests
 */

// ===== GLOBAL VARIABLES =====
let currentPage = 1;
let isLoading = false;
let searchTimeout = null;

// ===== DOCUMENT READY =====
document.addEventListener('DOMContentLoaded', function() {
    console.log('Job Fair MVC System - JavaScript Loaded');
    
    // Initialize all components
    initializeNavigation();
    initializeSearchForm();
    initializePagination();
    initializeModals();
    initializeAlerts();
    initializeTooltips();
    initializeFileUploads();
    initializeDatePickers();
    initializeScrollToTop();
    initializeFormValidation();
    initializeAjaxForms();
    initializeJobApplications();
    
    // Auto-hide alerts after 5 seconds
    setTimeout(hideAlerts, 5000);
});

// ===== NAVIGATION FUNCTIONS =====
function initializeNavigation() {
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarNav = document.querySelector('.navbar-nav');
    
    if (navbarToggler && navbarNav) {
        navbarToggler.addEventListener('click', function() {
            navbarNav.classList.toggle('show');
        });
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!navbarToggler.contains(e.target) && !navbarNav.contains(e.target)) {
                navbarNav.classList.remove('show');
            }
        });
    }
    
    // Highlight active navigation item
    highlightActiveNavItem();
}

function highlightActiveNavItem() {
    const currentPath = window.location.pathname + window.location.search;
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') && currentPath.includes(link.getAttribute('href'))) {
            link.classList.add('active');
        }
    });
}

// ===== SEARCH FUNCTIONS =====
function initializeSearchForm() {
    const searchForm = document.getElementById('searchForm');
    const searchInput = document.getElementById('searchInput');
    const categorySelect = document.getElementById('categorySelect');
    const locationSelect = document.getElementById('locationSelect');
    
    if (searchForm) {
        searchForm.addEventListener('submit', handleSearch);
    }
    
    if (searchInput) {
        searchInput.addEventListener('input', handleSearchInput);
    }
    
    if (categorySelect || locationSelect) {
        [categorySelect, locationSelect].forEach(element => {
            if (element) {
                element.addEventListener('change', handleFilterChange);
            }
        });
    }
    
    // Initialize advanced search toggle
    const advancedSearchToggle = document.getElementById('advancedSearchToggle');
    const advancedSearchForm = document.getElementById('advancedSearchForm');
    
    if (advancedSearchToggle && advancedSearchForm) {
        advancedSearchToggle.addEventListener('click', function() {
            advancedSearchForm.classList.toggle('d-none');
            this.textContent = advancedSearchForm.classList.contains('d-none') 
                ? 'ค้นหาแบบละเอียด' : 'ค้นหาแบบง่าย';
        });
    }
}

function handleSearch(e) {
    e.preventDefault();
    
    if (isLoading) return;
    
    const formData = new FormData(e.target);
    const searchParams = new URLSearchParams();
    
    for (let [key, value] of formData.entries()) {
        if (value.trim()) {
            searchParams.append(key, value.trim());
        }
    }
    
    searchParams.append('page', '1');
    
    // Update URL
    const newUrl = window.location.pathname + '?' + searchParams.toString();
    history.pushState({}, '', newUrl);
    
    // Perform search
    performSearch(searchParams);
}

function handleSearchInput(e) {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        if (e.target.value.length >= 2 || e.target.value.length === 0) {
            const form = e.target.closest('form');
            if (form) {
                handleSearch(new Event('submit', { bubbles: true, target: form }));
            }
        }
    }, 500);
}

function handleFilterChange(e) {
    const form = e.target.closest('form');
    if (form) {
        handleSearch(new Event('submit', { bubbles: true, target: form }));
    }
}

function performSearch(searchParams) {
    showLoading('กำลังค้นหา...');
    isLoading = true;
    
    fetch(`index.php?page=home&action=search`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: searchParams.toString()
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateJobResults(data.data);
            updatePagination(data.pagination);
            updateResultsCount(data.pagination.total);
        } else {
            showAlert('เกิดข้อผิดพลาดในการค้นหา: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Search error:', error);
        showAlert('เกิดข้อผิดพลาดในการเชื่อมต่อ', 'danger');
    })
    .finally(() => {
        hideLoading();
        isLoading = false;
    });
}

function updateJobResults(jobs) {
    const jobContainer = document.getElementById('jobResults');
    if (!jobContainer) return;
    
    if (jobs.length === 0) {
        jobContainer.innerHTML = `
            <div class="col-12">
                <div class="text-center p-5">
                    <h4>ไม่พบตำแหน่งงานที่ตรงกับเงื่อนไข</h4>
                    <p class="text-muted">ลองปรับเปลี่ยนคำค้นหาหรือเงื่อนไขการกรอง</p>
                </div>
            </div>
        `;
        return;
    }
    
    jobContainer.innerHTML = jobs.map(job => createJobCard(job)).join('');
    
    // Add fade-in animation
    jobContainer.querySelectorAll('.job-card').forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
}

function createJobCard(job) {
    return `
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card job-card h-100">
                <div class="card-body">
                    <h5 class="job-title">
                        <a href="index.php?page=jobs&action=view&id=${job.id}">${job.title}</a>
                    </h5>
                    <p class="job-company">
                        <i class="fas fa-building"></i> ${job.company_name || 'บริษัทไม่ระบุ'}
                    </p>
                    <p class="job-location">
                        <i class="fas fa-map-marker-alt"></i> ${job.location || 'ไม่ระบุ'}
                    </p>
                    <p class="job-salary">
                        <i class="fas fa-money-bill-wave"></i> ${formatSalary(job.salary_min, job.salary_max)}
                    </p>
                    <p class="card-text">${truncateText(job.description, 100)}</p>
                    <div class="job-tags">
                        <span class="job-tag">${job.category || 'ทั่วไป'}</span>
                        <span class="job-tag">${job.work_type || 'เต็มเวลา'}</span>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="job-meta d-flex justify-content-between align-items-center">
                        <small class="text-muted">${formatDate(job.created_at)}</small>
                        <div>
                            <a href="index.php?page=jobs&action=view&id=${job.id}" class="btn btn-outline-primary btn-sm">ดูรายละเอียด</a>
                            ${job.can_apply ? `<a href="index.php?page=applications&action=create&job_id=${job.id}" class="btn btn-primary btn-sm">สมัครงาน</a>` : ''}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
}

// ===== PAGINATION FUNCTIONS =====
function initializePagination() {
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('page-link')) {
            e.preventDefault();
            const page = e.target.getAttribute('data-page');
            if (page && !e.target.closest('.page-item').classList.contains('disabled')) {
                loadPage(parseInt(page));
            }
        }
    });
}

function loadPage(page) {
    if (isLoading || page === currentPage) return;
    
    const url = new URL(window.location);
    url.searchParams.set('page', page);
    
    history.pushState({}, '', url.toString());
    
    showLoading('กำลังโหลด...');
    isLoading = true;
    currentPage = page;
    
    // Reload current page with new page parameter
    window.location.reload();
}

function updatePagination(pagination) {
    const paginationContainer = document.getElementById('pagination');
    if (!paginationContainer || !pagination) return;
    
    const { current_page, total_pages, has_prev, has_next } = pagination;
    
    if (total_pages <= 1) {
        paginationContainer.style.display = 'none';
        return;
    }
    
    paginationContainer.style.display = 'flex';
    
    let paginationHTML = '<ul class="pagination">';
    
    // Previous button
    paginationHTML += `
        <li class="page-item ${has_prev ? '' : 'disabled'}">
            <a class="page-link" data-page="${current_page - 1}" href="#">ก่อนหน้า</a>
        </li>
    `;
    
    // Page numbers
    const startPage = Math.max(1, current_page - 2);
    const endPage = Math.min(total_pages, current_page + 2);
    
    if (startPage > 1) {
        paginationHTML += `
            <li class="page-item">
                <a class="page-link" data-page="1" href="#">1</a>
            </li>
        `;
        if (startPage > 2) {
            paginationHTML += '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
    }
    
    for (let i = startPage; i <= endPage; i++) {
        paginationHTML += `
            <li class="page-item ${i === current_page ? 'active' : ''}">
                <a class="page-link" data-page="${i}" href="#">${i}</a>
            </li>
        `;
    }
    
    if (endPage < total_pages) {
        if (endPage < total_pages - 1) {
            paginationHTML += '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
        paginationHTML += `
            <li class="page-item">
                <a class="page-link" data-page="${total_pages}" href="#">${total_pages}</a>
            </li>
        `;
    }
    
    // Next button
    paginationHTML += `
        <li class="page-item ${has_next ? '' : 'disabled'}">
            <a class="page-link" data-page="${current_page + 1}" href="#">ถัดไป</a>
        </li>
    `;
    
    paginationHTML += '</ul>';
    
    paginationContainer.innerHTML = paginationHTML;
}

function updateResultsCount(total) {
    const countElement = document.getElementById('resultsCount');
    if (countElement) {
        countElement.textContent = `พบ ${total.toLocaleString()} ตำแหน่งงาน`;
    }
}

// ===== MODAL FUNCTIONS =====
function initializeModals() {
    // Close modal when clicking outside
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal')) {
            closeModal(e.target);
        }
    });
    
    // Close modal with close button
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal-close') || e.target.closest('.modal-close')) {
            const modal = e.target.closest('.modal');
            if (modal) closeModal(modal);
        }
    });
    
    // Close modal with ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const openModal = document.querySelector('.modal.show');
            if (openModal) closeModal(openModal);
        }
    });
}

function showModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}

function closeModal(modal) {
    if (typeof modal === 'string') {
        modal = document.getElementById(modal);
    }
    if (modal) {
        modal.classList.remove('show');
        document.body.style.overflow = '';
    }
}

function createModal(title, content, buttons = []) {
    const modalId = 'dynamicModal' + Date.now();
    const modalHTML = `
        <div class="modal" id="${modalId}">
            <div class="modal-dialog">
                <div class="modal-header">
                    <h4 class="modal-title">${title}</h4>
                    <button class="modal-close" type="button">&times;</button>
                </div>
                <div class="modal-body">
                    ${content}
                </div>
                ${buttons.length > 0 ? `
                    <div class="modal-footer">
                        ${buttons.map(btn => `<button class="${btn.class || 'btn btn-secondary'}" onclick="${btn.onclick || ''}">${btn.text}</button>`).join('')}
                    </div>
                ` : ''}
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    showModal(modalId);
    
    // Auto-remove modal after closing
    setTimeout(() => {
        const modal = document.getElementById(modalId);
        if (modal && !modal.classList.contains('show')) {
            modal.remove();
        }
    }, 1000);
    
    return modalId;
}

// ===== ALERT FUNCTIONS =====
function initializeAlerts() {
    // Auto-close alerts
    document.querySelectorAll('.alert-dismissible').forEach(alert => {
        const closeBtn = alert.querySelector('.btn-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', () => closeAlert(alert));
        }
    });
}

function showAlert(message, type = 'info', duration = 5000) {
    const alertContainer = document.getElementById('alertContainer') || createAlertContainer();
    
    const alertId = 'alert' + Date.now();
    const alertHTML = `
        <div class="alert alert-${type} alert-dismissible fade-in" id="${alertId}" role="alert">
            ${message}
            <button type="button" class="btn-close" onclick="closeAlert('${alertId}')">&times;</button>
        </div>
    `;
    
    alertContainer.insertAdjacentHTML('afterbegin', alertHTML);
    
    if (duration > 0) {
        setTimeout(() => closeAlert(alertId), duration);
    }
}

function createAlertContainer() {
    const container = document.createElement('div');
    container.id = 'alertContainer';
    container.className = 'fixed-top';
    container.style.cssText = 'top: 80px; z-index: 1055; pointer-events: none;';
    
    const innerContainer = document.createElement('div');
    innerContainer.className = 'container';
    innerContainer.style.pointerEvents = 'auto';
    
    container.appendChild(innerContainer);
    document.body.appendChild(container);
    
    return innerContainer;
}

function closeAlert(alert) {
    if (typeof alert === 'string') {
        alert = document.getElementById(alert);
    }
    if (alert) {
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-20px)';
        setTimeout(() => alert.remove(), 300);
    }
}

function hideAlerts() {
    document.querySelectorAll('.alert').forEach(alert => {
        if (!alert.querySelector('.btn-close:hover')) {
            closeAlert(alert);
        }
    });
}

// ===== TOOLTIP FUNCTIONS =====
function initializeTooltips() {
    document.querySelectorAll('[data-tooltip]').forEach(element => {
        element.addEventListener('mouseenter', showTooltip);
        element.addEventListener('mouseleave', hideTooltip);
    });
}

function showTooltip(e) {
    const text = e.target.getAttribute('data-tooltip');
    if (!text) return;
    
    const tooltip = document.createElement('div');
    tooltip.className = 'tooltip-custom';
    tooltip.textContent = text;
    tooltip.style.cssText = `
        position: absolute;
        background: #333;
        color: white;
        padding: 8px 12px;
        border-radius: 4px;
        font-size: 12px;
        z-index: 9999;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.3s;
    `;
    
    document.body.appendChild(tooltip);
    
    // Position tooltip
    const rect = e.target.getBoundingClientRect();
    tooltip.style.left = (rect.left + rect.width/2 - tooltip.offsetWidth/2) + 'px';
    tooltip.style.top = (rect.top - tooltip.offsetHeight - 5) + 'px';
    
    setTimeout(() => tooltip.style.opacity = '1', 10);
    
    e.target.tooltip = tooltip;
}

function hideTooltip(e) {
    if (e.target.tooltip) {
        e.target.tooltip.remove();
        delete e.target.tooltip;
    }
}

// ===== FILE UPLOAD FUNCTIONS =====
function initializeFileUploads() {
    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.addEventListener('change', handleFileUpload);
    });
    
    // Drag and drop support
    document.querySelectorAll('.file-drop-zone').forEach(zone => {
        zone.addEventListener('dragover', handleDragOver);
        zone.addEventListener('dragleave', handleDragLeave);
        zone.addEventListener('drop', handleFileDrop);
    });
}

function handleFileUpload(e) {
    const file = e.target.files[0];
    if (!file) return;
    
    const maxSize = parseInt(e.target.getAttribute('data-max-size')) || (5 * 1024 * 1024); // 5MB default
    const allowedTypes = e.target.getAttribute('data-allowed-types')?.split(',') || [];
    
    // Validate file size
    if (file.size > maxSize) {
        showAlert(`ขนาดไฟล์เกินกำหนด (สูงสุด ${formatFileSize(maxSize)})`, 'danger');
        e.target.value = '';
        return;
    }
    
    // Validate file type
    if (allowedTypes.length > 0) {
        const fileExtension = file.name.split('.').pop().toLowerCase();
        if (!allowedTypes.includes(fileExtension)) {
            showAlert(`ประเภทไฟล์ไม่ถูกต้อง (อนุญาต: ${allowedTypes.join(', ')})`, 'danger');
            e.target.value = '';
            return;
        }
    }
    
    // Show file info
    updateFileInfo(e.target, file);
}

function updateFileInfo(input, file) {
    const infoElement = input.nextElementSibling;
    if (infoElement && infoElement.classList.contains('file-info')) {
        infoElement.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-file me-2"></i>
                <span>${file.name}</span>
                <small class="text-muted ms-2">(${formatFileSize(file.size)})</small>
                <button type="button" class="btn btn-sm btn-outline-danger ms-auto" onclick="clearFileInput('${input.id}')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
    }
}

function clearFileInput(inputId) {
    const input = document.getElementById(inputId);
    if (input) {
        input.value = '';
        const infoElement = input.nextElementSibling;
        if (infoElement && infoElement.classList.contains('file-info')) {
            infoElement.innerHTML = '';
        }
    }
}

function handleDragOver(e) {
    e.preventDefault();
    e.target.classList.add('drag-over');
}

function handleDragLeave(e) {
    e.target.classList.remove('drag-over');
}

function handleFileDrop(e) {
    e.preventDefault();
    e.target.classList.remove('drag-over');
    
    const files = e.dataTransfer.files;
    const input = e.target.querySelector('input[type="file"]');
    if (input && files.length > 0) {
        input.files = files;
        input.dispatchEvent(new Event('change'));
    }
}

// ===== DATE PICKER FUNCTIONS =====
function initializeDatePickers() {
    document.querySelectorAll('input[type="date"]').forEach(input => {
        // Set min date to today for future dates
        if (input.classList.contains('future-date')) {
            input.min = new Date().toISOString().split('T')[0];
        }
        
        // Format date display for Thai locale
        input.addEventListener('change', function() {
            const date = new Date(this.value);
            if (!isNaN(date)) {
                this.setAttribute('data-formatted', formatDateThai(date));
            }
        });
    });
}

// ===== SCROLL TO TOP =====
function initializeScrollToTop() {
    const scrollBtn = document.querySelector('.scroll-to-top') || createScrollToTopButton();
    
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            scrollBtn.classList.add('show');
        } else {
            scrollBtn.classList.remove('show');
        }
    });
    
    scrollBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

function createScrollToTopButton() {
    const btn = document.createElement('button');
    btn.className = 'scroll-to-top';
    btn.innerHTML = '<i class="fas fa-arrow-up"></i>';
    btn.setAttribute('aria-label', 'กลับไปด้านบน');
    document.body.appendChild(btn);
    return btn;
}

// ===== FORM VALIDATION =====
function initializeFormValidation() {
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', validateForm);
        
        // Real-time validation
        form.querySelectorAll('input, select, textarea').forEach(field => {
            field.addEventListener('blur', () => validateField(field));
            field.addEventListener('input', () => clearFieldError(field));
        });
    });
}

function validateForm(e) {
    const form = e.target;
    let isValid = true;
    
    // Clear previous errors
    form.querySelectorAll('.field-error').forEach(error => error.remove());
    form.querySelectorAll('.is-invalid').forEach(field => field.classList.remove('is-invalid'));
    
    // Validate required fields
    form.querySelectorAll('[required]').forEach(field => {
        if (!validateField(field)) {
            isValid = false;
        }
    });
    
    // Validate email fields
    form.querySelectorAll('input[type="email"]').forEach(field => {
        if (field.value && !validateEmail(field.value)) {
            showFieldError(field, 'กรุณากรอกอีเมลที่ถูกต้อง');
            isValid = false;
        }
    });
    
    // Validate password confirmation
    const password = form.querySelector('input[name="password"]');
    const confirmPassword = form.querySelector('input[name="confirm_password"]');
    if (password && confirmPassword && password.value !== confirmPassword.value) {
        showFieldError(confirmPassword, 'รหัสผ่านไม่ตรงกัน');
        isValid = false;
    }
    
    if (!isValid) {
        e.preventDefault();
        const firstError = form.querySelector('.is-invalid');
        if (firstError) {
            firstError.focus();
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
}

function validateField(field) {
    clearFieldError(field);
    
    if (field.hasAttribute('required') && !field.value.trim()) {
        showFieldError(field, 'กรุณากรอกข้อมูลในช่องนี้');
        return false;
    }
    
    if (field.type === 'email' && field.value && !validateEmail(field.value)) {
        showFieldError(field, 'กรุณากรอกอีเมลที่ถูกต้อง');
        return false;
    }
    
    return true;
}

function showFieldError(field, message) {
    field.classList.add('is-invalid');
    
    const errorElement = document.createElement('div');
    errorElement.className = 'field-error text-danger mt-1';
    errorElement.textContent = message;
    
    field.parentNode.appendChild(errorElement);
}

function clearFieldError(field) {
    field.classList.remove('is-invalid');
    const existingError = field.parentNode.querySelector('.field-error');
    if (existingError) {
        existingError.remove();
    }
}

// ===== AJAX FORMS =====
function initializeAjaxForms() {
    document.querySelectorAll('.ajax-form').forEach(form => {
        form.addEventListener('submit', handleAjaxForm);
    });
}

function handleAjaxForm(e) {
    e.preventDefault();
    
    const form = e.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn?.textContent;
    
    // Show loading state
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner"></span> กำลังประมวลผล...';
    }
    
    const formData = new FormData(form);
    
    fetch(form.action || window.location.href, {
        method: form.method || 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message || 'ดำเนินการสำเร็จ', 'success');
            if (data.redirect) {
                setTimeout(() => window.location.href = data.redirect, 1000);
            }
            if (data.reload) {
                setTimeout(() => window.location.reload(), 1000);
            }
        } else {
            showAlert(data.message || 'เกิดข้อผิดพลาด', 'danger');
        }
    })
    .catch(error => {
        console.error('AJAX form error:', error);
        showAlert('เกิดข้อผิดพลาดในการเชื่อมต่อ', 'danger');
    })
    .finally(() => {
        // Reset button state
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    });
}

// ===== JOB APPLICATION FUNCTIONS =====
function initializeJobApplications() {
    // Quick apply buttons
    document.querySelectorAll('.quick-apply-btn').forEach(btn => {
        btn.addEventListener('click', handleQuickApply);
    });
    
    // Application status updates
    document.querySelectorAll('.update-status-btn').forEach(btn => {
        btn.addEventListener('click', handleStatusUpdate);
    });
    
    // Withdraw application
    document.querySelectorAll('.withdraw-application-btn').forEach(btn => {
        btn.addEventListener('click', handleWithdrawApplication);
    });
}

function handleQuickApply(e) {
    e.preventDefault();
    
    const jobId = e.target.getAttribute('data-job-id');
    const jobTitle = e.target.getAttribute('data-job-title');
    
    if (!confirm(`คุณต้องการสมัครงาน "${jobTitle}" หรือไม่?`)) {
        return;
    }
    
    const formData = new FormData();
    formData.append('job_id', jobId);
    formData.append('csrf_token', document.querySelector('meta[name="csrf-token"]')?.content || '');
    
    fetch('index.php?page=applications&action=create', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('สมัครงานเรียบร้อยแล้ว', 'success');
            e.target.textContent = 'สมัครแล้ว';
            e.target.disabled = true;
        } else {
            showAlert(data.message || 'ไม่สามารถสมัครงานได้', 'danger');
        }
    })
    .catch(error => {
        console.error('Quick apply error:', error);
        showAlert('เกิดข้อผิดพลาดในการสมัครงาน', 'danger');
    });
}

function handleStatusUpdate(e) {
    const applicationId = e.target.getAttribute('data-application-id');
    const newStatus = e.target.getAttribute('data-new-status');
    
    const formData = new FormData();
    formData.append('application_id', applicationId);
    formData.append('status', newStatus);
    formData.append('csrf_token', document.querySelector('meta[name="csrf-token"]')?.content || '');
    
    fetch('index.php?page=applications&action=status', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('อัปเดตสถานะเรียบร้อยแล้ว', 'success');
            // Update status display
            const statusElement = document.querySelector(`[data-application-id="${applicationId}"] .status`);
            if (statusElement) {
                statusElement.textContent = data.status_label;
                statusElement.className = `badge status-${newStatus}`;
            }
        } else {
            showAlert(data.message || 'ไม่สามารถอัปเดตสถานะได้', 'danger');
        }
    })
    .catch(error => {
        console.error('Status update error:', error);
        showAlert('เกิดข้อผิดพลาดในการอัปเดตสถานะ', 'danger');
    });
}

function handleWithdrawApplication(e) {
    e.preventDefault();
    
    const applicationId = e.target.getAttribute('data-application-id');
    const jobTitle = e.target.getAttribute('data-job-title');
    
    if (!confirm(`คุณต้องการถอนใบสมัครงาน "${jobTitle}" หรือไม่?`)) {
        return;
    }
    
    const formData = new FormData();
    formData.append('application_id', applicationId);
    formData.append('csrf_token', document.querySelector('meta[name="csrf-token"]')?.content || '');
    
    fetch('index.php?page=applications&action=withdraw', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('ถอนใบสมัครเรียบร้อยแล้ว', 'success');
            // Remove or update the application row
            const applicationRow = e.target.closest('.application-row');
            if (applicationRow) {
                applicationRow.style.opacity = '0.5';
                applicationRow.querySelector('.status').textContent = 'ถอนแล้ว';
            }
        } else {
            showAlert(data.message || 'ไม่สามารถถอนใบสมัครได้', 'danger');
        }
    })
    .catch(error => {
        console.error('Withdraw application error:', error);
        showAlert('เกิดข้อผิดพลาดในการถอนใบสมัคร', 'danger');
    });
}

// ===== UTILITY FUNCTIONS =====
function showLoading(message = 'กำลังโหลด...') {
    const loadingElement = document.getElementById('globalLoading') || createLoadingElement();
    loadingElement.querySelector('.loading-text').textContent = message;
    loadingElement.style.display = 'flex';
}

function hideLoading() {
    const loadingElement = document.getElementById('globalLoading');
    if (loadingElement) {
        loadingElement.style.display = 'none';
    }
}

function createLoadingElement() {
    const loading = document.createElement('div');
    loading.id = 'globalLoading';
    loading.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255,255,255,0.9);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    `;
    loading.innerHTML = `
        <div class="text-center">
            <div class="spinner mb-3"></div>
            <div class="loading-text">กำลังโหลด...</div>
        </div>
    `;
    document.body.appendChild(loading);
    return loading;
}

function formatSalary(min, max) {
    if (!min) return 'ตามตกลง';
    
    const formatNumber = (num) => num.toLocaleString('th-TH');
    
    if (!max || min === max) {
        return formatNumber(min) + ' บาท';
    }
    
    return formatNumber(min) + ' - ' + formatNumber(max) + ' บาท';
}

function formatDate(dateString) {
    if (!dateString) return '';
    
    const date = new Date(dateString);
    return date.toLocaleDateString('th-TH', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

function formatDateThai(date) {
    const months = [
        'มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน',
        'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'
    ];
    
    return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear() + 543}`;
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function truncateText(text, length = 100) {
    if (!text || text.length <= length) return text;
    return text.substring(0, length) + '...';
}

function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function throttle(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    }
}

// ===== GLOBAL FUNCTIONS (for inline usage) =====
window.showModal = showModal;
window.closeModal = closeModal;
window.showAlert = showAlert;
window.clearFileInput = clearFileInput;
window.confirmDelete = function(message = 'คุณต้องการลบรายการนี้หรือไม่?') {
    return confirm(message);
};

// ===== DEBUGGING FUNCTIONS =====
function debug(...args) {
    if (window.console && typeof console.log === 'function') {
        console.log('[Job Fair MVC Debug]', ...args);
    }
}

// Log that script is ready
debug('Script initialized successfully');