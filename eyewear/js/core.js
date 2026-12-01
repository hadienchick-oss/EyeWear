// =========================================================
// 1. ĐIỀU HƯỚNG TAB, MENU MOBILE & DROPDOWN TÀI KHOẢN
// =========================================================
function switchTab(tabId, el) {
    document.querySelectorAll('.section-view').forEach(sec => sec.classList.remove('active'));
    document.querySelectorAll('.nav-links a, .sidebar-nav-item').forEach(link => link.classList.remove('active'));

    const target = document.getElementById(tabId);
    if (target) target.classList.add('active');
    if (el) {
        el.classList.add('active');
    } else {
        document.querySelectorAll(`[onclick*="switchTab('${tabId}'"]`).forEach(btn => btn.classList.add('active'));
    }

    const navLinks = document.querySelector('.nav-links');
    if (navLinks) navLinks.classList.remove('open');
}

function toggleMobileMenu() {
    const navLinks = document.querySelector('.nav-links');
    if (navLinks) navLinks.classList.toggle('open');
}

function toggleUserDropdown(e) {
    if (e) e.stopPropagation();
    const menu = document.getElementById('userDropdownMenu');
    if (menu) menu.classList.toggle('open');
}

document.addEventListener('click', function(e) {
    const userDropdown = document.getElementById('userDropdown');
    const userMenu = document.getElementById('userDropdownMenu');
    if (userDropdown && userMenu && !userDropdown.contains(e.target)) {
        userMenu.classList.remove('open');
    }
});


// =========================================================
// 2. QUẢN LÝ POPUP / MODAL DÙNG CHUNG
// =========================================================
function openModal(modalId, autoFocus = true) {
    const modal = document.getElementById(modalId);
    if (!modal) return;
    modal.classList.add('open');
    modal.scrollTop = 0;

    const box = modal.querySelector('.modal-box');
    if (box) box.scrollTop = 0;

    if (autoFocus) {
        setTimeout(() => {
            const firstInput = modal.querySelector('input:not([type="hidden"]):not([readonly]), select, textarea');
            if (firstInput) firstInput.focus({ preventScroll: true });
        }, 60);
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.classList.remove('open');
}

function switchAuthModal(fromModalId, toModalId) {
    closeModal(fromModalId);
    openModal(toModalId);
}

