/**
 * Maha Divta Sembiring Portfolio — Main JavaScript
 * Phase 1: UI/UX & Front-End
 */

// ============================================================
// NAVBAR — Scroll behavior (transparent → solid)
// ============================================================
const initNavbar = () => {
    const navbar = document.getElementById('navbar');
    if (!navbar) { return; }

    const handleScroll = () => {
        if (window.scrollY > 20) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    };

    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll(); // run once on load
};

// ============================================================
// MOBILE MENU — Hamburger toggle
// ============================================================
const initMobileMenu = () => {
    const toggleBtn  = document.getElementById('menu-toggle');
    const closeBtn   = document.getElementById('menu-close');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuLinks  = document.querySelectorAll('.mobile-nav-link');
    const overlay    = document.getElementById('menu-overlay');

    if (!toggleBtn || !mobileMenu) { return; }

    const openMenu = () => {
        mobileMenu.classList.remove('translate-x-full', 'opacity-0', 'pointer-events-none');
        mobileMenu.classList.add('translate-x-0', 'opacity-100');
        overlay?.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        toggleBtn.setAttribute('aria-expanded', 'true');
    };

    const closeMenu = () => {
        mobileMenu.classList.add('translate-x-full', 'opacity-0', 'pointer-events-none');
        mobileMenu.classList.remove('translate-x-0', 'opacity-100');
        overlay?.classList.add('hidden');
        document.body.style.overflow = '';
        toggleBtn.setAttribute('aria-expanded', 'false');
    };

    toggleBtn.addEventListener('click', openMenu);
    closeBtn?.addEventListener('click', closeMenu);
    overlay?.addEventListener('click', closeMenu);

    menuLinks.forEach(link => {
        link.addEventListener('click', closeMenu);
    });

    // Close on ESC key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') { closeMenu(); }
    });
};

// ============================================================
// ACTIVE NAV LINK — Highlight current section in navbar
// ============================================================
const initActiveNavLink = () => {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link[data-section]');

    if (!sections.length || !navLinks.length) { return; }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const id = entry.target.getAttribute('id');
                navLinks.forEach((link) => {
                    const isActive = link.getAttribute('data-section') === id;
                    link.classList.toggle('nav-link-active', isActive);
                });
            }
        });
    }, {
        rootMargin: '-20% 0px -70% 0px',
        threshold: 0,
    });

    sections.forEach(section => observer.observe(section));
};

// ============================================================
// SCROLL REVEAL — Animate elements on scroll
// ============================================================
const initScrollReveal = () => {
    const revealElements = document.querySelectorAll('.reveal');

    if (!revealElements.length) { return; }

    // Respect prefers-reduced-motion
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) {
        revealElements.forEach(el => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                // Stagger siblings
                const siblings = entry.target.parentElement?.querySelectorAll('.reveal');
                let delay = 0;
                siblings?.forEach((sibling, i) => {
                    if (sibling === entry.target) { delay = i * 100; }
                });

                setTimeout(() => {
                    entry.target.classList.add('is-visible');
                }, delay);

                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -40px 0px',
    });

    revealElements.forEach(el => observer.observe(el));
};

// ============================================================
// SMOOTH SCROLL — Override for anchor links with offset
// ============================================================
const initSmoothScroll = () => {
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', (e) => {
            const href = anchor.getAttribute('href');
            if (!href || href === '#' || href === '#!') { return; }
            try {
                const target = document.querySelector(href);
                if (!target) { return; }
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            } catch {
                // If selector is invalid, fallback to normal navigation
            }
        });
    });
};

// ============================================================
// PROJECT DETAIL MODAL — Interactive preview & details
// ============================================================
const initProjectModal = () => {
    const modal = document.getElementById('project-detail-modal');
    if (!modal) { return; }

    const dataScript = document.getElementById('projects-data');
    if (!dataScript) { return; }

    let projects = {};
    try {
        projects = JSON.parse(dataScript.textContent || '{}');
    } catch {
        return;
    }

    const modalBox = document.getElementById('modal-box');
    const closeBtn = document.getElementById('modal-close-btn');
    const backdrop = document.getElementById('modal-backdrop');
    const categoryEl = document.getElementById('modal-category');
    const titleEl = document.getElementById('modal-title');
    const descEl = document.getElementById('modal-description');
    const contributionEl = document.getElementById('modal-contribution');
    const highlightsEl = document.getElementById('modal-highlights-list');
    const techListEl = document.getElementById('modal-tech-list');
    const liveLinkEl = document.getElementById('modal-live-link');
    const githubLinkEl = document.getElementById('modal-github-link');

    const openModal = (projectKey) => {
        const p = projects[projectKey];
        if (!p) { return; }

        if (categoryEl) {
            categoryEl.textContent = p.category;
            categoryEl.className = `badge ${p.badgeClass || 'badge-blue'}`;
        }
        if (titleEl) { titleEl.textContent = p.title; }
        if (descEl) { descEl.textContent = p.description; }
        if (contributionEl) { contributionEl.textContent = p.contribution; }

        if (highlightsEl) {
            highlightsEl.innerHTML = '';
            (p.highlights || []).forEach((h) => {
                const li = document.createElement('li');
                li.className = 'flex items-start gap-2 text-sm leading-relaxed';
                li.style.color = 'var(--color-text-secondary)';
                li.innerHTML = `
                    <span class="flex-shrink-0 w-1.5 h-1.5 rounded-full mt-2" style="background: var(--gradient-primary);"></span>
                    <span>${h}</span>
                `;
                highlightsEl.appendChild(li);
            });
        }

        if (techListEl) {
            techListEl.innerHTML = '';
            (p.technologies || []).forEach((tech) => {
                const badge = document.createElement('span');
                badge.className = 'badge badge-neutral text-xs';
                badge.textContent = tech;
                techListEl.appendChild(badge);
            });
        }

        if (liveLinkEl) {
            if (p.liveUrl) {
                liveLinkEl.href = p.liveUrl;
                liveLinkEl.classList.remove('hidden');
            } else {
                liveLinkEl.classList.add('hidden');
            }
        }

        if (githubLinkEl) {
            if (p.githubUrl) {
                githubLinkEl.href = p.githubUrl;
                githubLinkEl.classList.remove('hidden');
            } else {
                githubLinkEl.classList.add('hidden');
            }
        }

        modal.classList.remove('opacity-0', 'pointer-events-none');
        modal.classList.add('opacity-100');
        if (modalBox) {
            modalBox.classList.remove('scale-95');
            modalBox.classList.add('scale-100');
        }
        document.body.style.overflow = 'hidden';
    };

    const closeModal = () => {
        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0', 'pointer-events-none');
        if (modalBox) {
            modalBox.classList.remove('scale-100');
            modalBox.classList.add('scale-95');
        }
        document.body.style.overflow = '';
    };

    document.querySelectorAll('[data-project-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const key = btn.getAttribute('data-project-modal');
            openModal(key);
        });
    });

    closeBtn?.addEventListener('click', closeModal);
    backdrop?.addEventListener('click', closeModal);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('pointer-events-none')) {
            closeModal();
        }
    });
};

// ============================================================
// CONTACT FORM — Real backend submission via Fetch API
// ============================================================
const initContactForm = () => {
    const form = document.getElementById('contact-form');
    const notice = document.getElementById('contact-form-notice');
    const submitBtn = document.getElementById('contact-submit-btn');
    if (!form || !notice) { return; }

    const escapeHtml = (value) => String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');

    const renderNotice = (type, title, bodyHtml) => {
        const isError = type === 'error';
        notice.className = 'mt-4 p-4 rounded-xl border text-xs block transition-all duration-300';
        notice.style.background = isError ? 'rgba(239,68,68,0.08)' : 'rgba(16,185,129,0.1)';
        notice.style.borderColor = isError ? 'rgba(239,68,68,0.3)' : 'rgba(16,185,129,0.3)';
        notice.style.color = isError ? '#FCA5A5' : '#6EE7B7';

        notice.innerHTML = `
            <div class="space-y-1">
                <span class="font-semibold text-white block">${escapeHtml(title)}</span>
                <div class="leading-relaxed">${bodyHtml}</div>
            </div>
        `;
        notice.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    };

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const originalBtnHtml = submitBtn ? submitBtn.innerHTML : '';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span>Sending...</span>';
        }

        try {
            const formData = new FormData(form);
            const csrfToken = form.querySelector('input[name="_token"]')?.value || '';

            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: formData,
            });

            const payload = await response.json().catch(() => ({}));

            if (response.ok) {
                renderNotice(
                    'success',
                    'Message Sent Successfully',
                    `<p>${escapeHtml(payload.message || 'Thank you! Your message has been saved.')}</p>`
                );
                form.reset();
            } else if (response.status === 422 && payload.errors) {
                const errorList = Object.values(payload.errors)
                    .flat()
                    .map((msg) => `<li>${escapeHtml(msg)}</li>`)
                    .join('');
                renderNotice('error', 'Please check your input', `<ul class="list-disc list-inside space-y-0.5">${errorList}</ul>`);
            } else {
                renderNotice('error', 'Unable to Send Message', `<p>${escapeHtml(payload.message || 'Please try again in a moment.')}</p>`);
            }
        } catch {
            renderNotice('error', 'Network Error', '<p>Could not connect to the server. Please try again.</p>');
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;
            }
        }
    });
};

// ============================================================
// CV DOWNLOAD — Handler for pending CV state
// ============================================================
const showNotification = (message) => {
    let toast = document.getElementById('portfolio-toast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'portfolio-toast';
        toast.className = 'fixed bottom-6 right-6 z-50 max-w-sm p-4 rounded-xl border text-xs shadow-2xl transition-all duration-300 transform translate-y-10 opacity-0 pointer-events-none';
        toast.style.background = 'var(--color-bg-surface)';
        toast.style.borderColor = 'rgba(37,99,235,0.4)';
        toast.style.color = 'var(--color-text-primary)';
        toast.setAttribute('role', 'alert');
        document.body.appendChild(toast);
    }
    toast.innerHTML = `
        <div class="flex items-start gap-3">
            <svg class="w-4 h-4 text-blue-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div class="space-y-1">
                <span class="font-semibold block text-white">Status Notice</span>
                <p class="leading-relaxed text-slate-300">${message}</p>
            </div>
        </div>
    `;
    toast.classList.remove('translate-y-10', 'opacity-0', 'pointer-events-none');
    toast.classList.add('translate-y-0', 'opacity-100');

    setTimeout(() => {
        toast.classList.remove('translate-y-0', 'opacity-100');
        toast.classList.add('translate-y-10', 'opacity-0', 'pointer-events-none');
    }, 4500);
};

const initCvDownload = () => {
    document.querySelectorAll('[data-cv-pending="true"]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            showNotification('CV document is currently pending upload. In the meantime, feel free to reach out via LinkedIn or email to request my resume.');
        });
    });
};

// ============================================================
// INIT — Run all on DOM ready
// ============================================================
document.addEventListener('DOMContentLoaded', () => {
    initNavbar();
    initMobileMenu();
    initActiveNavLink();
    initScrollReveal();
    initSmoothScroll();
    initProjectModal();
    initContactForm();
    initCvDownload();
});
