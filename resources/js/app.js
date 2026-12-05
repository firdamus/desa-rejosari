// Scroll reveal observer
document.addEventListener('DOMContentLoaded', () => {
    const revealEls = document.querySelectorAll(
        '.scroll-reveal, .scroll-reveal-left, .scroll-reveal-right, .scroll-reveal-scale'
    );

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('revealed');
                    }
                });
            },
            { threshold: 0.1, rootMargin: '0px 0px -30px 0px' }
        );

        revealEls.forEach((el) => observer.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('revealed'));
    }

    // Navbar dropdowns
    const dropdownButtons = document.querySelectorAll('[data-dropdown-toggle]');
    const dropdownMenus = document.querySelectorAll('[data-dropdown-menu]');

    dropdownButtons.forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const targetId = btn.getAttribute('data-dropdown-toggle');
            const targetMenu = document.getElementById(targetId);
            const chevron = btn.querySelector('[data-chevron]');
            const isCurrentlyOpen = targetMenu && !targetMenu.classList.contains('hidden');

            dropdownMenus.forEach((menu) => menu.classList.add('hidden'));
            document.querySelectorAll('[data-chevron]').forEach((c) => c.classList.remove('rotate-180'));

            if (targetMenu && !isCurrentlyOpen) {
                targetMenu.classList.remove('hidden');
                if (chevron) chevron.classList.add('rotate-180');
            }
        });
    });

    document.addEventListener('click', () => {
        dropdownMenus.forEach((menu) => menu.classList.add('hidden'));
        document.querySelectorAll('[data-chevron]').forEach((c) => c.classList.remove('rotate-180'));
    });

    // Mobile menu toggle
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-navigation-menu');
    const iconMenuOpen = document.getElementById('icon-menu-open');
    const iconMenuClose = document.getElementById('icon-menu-close');

    if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            if (iconMenuOpen) iconMenuOpen.classList.toggle('hidden', !isHidden);
            if (iconMenuClose) iconMenuClose.classList.toggle('hidden', isHidden);
        });
    }

    // Mobile submenu accordion
    document.querySelectorAll('[data-mobile-sub-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-mobile-sub-toggle');
            const target = document.getElementById(targetId);
            const chevron = btn.querySelector('[data-mobile-chevron]');
            if (target) {
                target.classList.toggle('hidden');
                if (chevron) chevron.classList.toggle('rotate-180');
            }
        });
    });

    // Share link helper
    window.copyShareLink = function (url, toastMessage = 'Tautan berhasil disalin!') {
        const text = url || window.location.href;
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).catch(() => {});
        }
        const existing = document.getElementById('share-toast');
        if (existing) existing.remove();
        const toast = document.createElement('div');
        toast.id = 'share-toast';
        toast.className = 'fixed bottom-6 right-6 z-50 bg-gray-900 text-white px-4 py-3 rounded-xl shadow-2xl flex items-center gap-2.5 text-xs font-semibold animate-fade-in';
        toast.innerHTML = `<svg class="h-4 w-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg><span>${toastMessage}</span>`;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    };
});
