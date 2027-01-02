document.addEventListener('DOMContentLoaded', () => {
    // 1. Theme Persistence (Biru Akademik / Dark Slate / Emerald)
    const savedTheme = localStorage.getItem('siperkas_theme') || 'academic';
    document.body.setAttribute('data-theme', savedTheme);

    const syncThemeButtons = (active) => {
        document.querySelectorAll('[data-theme-btn]').forEach((btn) => {
            const isMatch = btn.getAttribute('data-theme-btn') === active;
            btn.classList.toggle('bg-slate-900', isMatch);
            btn.classList.toggle('text-white', isMatch);
            btn.classList.toggle('text-slate-600', !isMatch);
            btn.classList.toggle('hover:bg-slate-200', !isMatch);
        });
    };
    syncThemeButtons(savedTheme);

    document.querySelectorAll('[data-theme-btn]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const nextTheme = btn.getAttribute('data-theme-btn');
            document.body.setAttribute('data-theme', nextTheme);
            localStorage.setItem('siperkas_theme', nextTheme);
            syncThemeButtons(nextTheme);
        });
    });

    // 2. Mobile Sidebar Drawer
    const sidebar = document.getElementById('mobile-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const toggleSidebar = (show) => {
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('-translate-x-full', !show);
        backdrop.classList.toggle('hidden', !show);
        document.body.classList.toggle('overflow-hidden', show);
    };
    document.querySelectorAll('[data-sidebar-open]').forEach((btn) => btn.addEventListener('click', () => toggleSidebar(true)));
    document.querySelectorAll('[data-sidebar-close]').forEach((btn) => btn.addEventListener('click', () => toggleSidebar(false)));
    if (backdrop) backdrop.addEventListener('click', () => toggleSidebar(false));

    // 3. Password Visibility Toggle
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.getAttribute('data-toggle-password'));
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.querySelector('[data-eye-open]')?.classList.toggle('hidden', show);
            btn.querySelector('[data-eye-closed]')?.classList.toggle('hidden', !show);
        });
    });

    // 4. Image Upload Preview
    document.querySelectorAll('[data-image-input]').forEach((input) => {
        input.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (!file) return;
            const previewEl = document.getElementById(input.getAttribute('data-image-preview') || '');
            const placeholderEl = document.getElementById(input.getAttribute('data-image-placeholder') || '');
            const filenameEl = document.getElementById(input.getAttribute('data-image-filename') || '');
            const reader = new FileReader();
            reader.onload = (ev) => {
                if (previewEl) {
                    previewEl.src = ev.target.result;
                    previewEl.classList.remove('hidden');
                }
                if (placeholderEl) placeholderEl.classList.add('hidden');
                if (filenameEl) {
                    filenameEl.textContent = `File dipilih: ${file.name}`;
                    filenameEl.classList.remove('hidden');
                }
            };
            reader.readAsDataURL(file);
        });
    });

    // 5. Toast Notification Helper
    window.showToast = (message, type = 'success') => {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const colors = {
            success: 'bg-emerald-600 text-white',
            info: 'bg-slate-800 text-white',
            error: 'bg-rose-600 text-white',
            danger: 'bg-rose-600 text-white',
        };
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto px-4 py-2.5 rounded-xl shadow-lg text-xs font-medium flex items-center gap-2 fade-in ${colors[type] || colors.success}`;
        toast.innerHTML = `
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span>${message}</span>
        `;
        container.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    };

    // 6. Generic Modal Controls (Delete / Reject / Add Master)
    const openModalById = (id) => {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.remove('hidden');
        el.classList.add('flex');
    };
    const closeModalEl = (el) => {
        if (!el) return;
        el.classList.add('hidden');
        el.classList.remove('flex');
    };

    document.querySelectorAll('[data-open-modal]').forEach((btn) => {
        btn.addEventListener('click', () => openModalById(btn.getAttribute('data-open-modal')));
    });

    document.querySelectorAll('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', () => closeModalEl(btn.closest('[data-modal]')));
    });

    document.querySelectorAll('[data-modal]').forEach((backdropEl) => {
        backdropEl.addEventListener('click', (e) => {
            if (e.target === backdropEl) closeModalEl(backdropEl);
        });
    });

    // Delete Modal (Mahasiswa)
    let pendingDeleteTarget = null;
    document.querySelectorAll('[data-open-delete]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const title = btn.getAttribute('data-report-title') || 'laporan ini';
            const targetId = btn.getAttribute('data-row-id');
            pendingDeleteTarget = targetId ? document.getElementById(targetId) : null;
            const titleEl = document.getElementById('delete-modal-title');
            if (titleEl) titleEl.textContent = `"${title}"`;
            openModalById('delete-modal');
        });
    });

    const confirmDeleteBtn = document.getElementById('confirm-delete-btn');
    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', () => {
            if (pendingDeleteTarget) pendingDeleteTarget.remove();
            pendingDeleteTarget = null;
            closeModalEl(document.getElementById('delete-modal'));
            window.showToast('Laporan berstatus Verifikasi berhasil dihapus (simulasi).', 'danger');
        });
    }

    // 7. Pill Filter (Mahasiswa Laporan Saya & Petugas Tugas Saya)
    document.querySelectorAll('[data-pill-filter-group]').forEach((group) => {
        const buttons = group.querySelectorAll('[data-pill-status]');
        const itemsSelector = group.getAttribute('data-pill-filter-group');
        const counterId = group.getAttribute('data-pill-counter');
        const emptyId = group.getAttribute('data-pill-empty');

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const status = btn.getAttribute('data-pill-status');
                buttons.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('bg-brand', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('border-brand', active);
                    b.classList.toggle('bg-white', !active);
                    b.classList.toggle('text-slate-600', !active);
                    b.classList.toggle('border-slate-200', !active);
                });

                const items = document.querySelectorAll(itemsSelector);
                let visible = 0;
                items.forEach((item) => {
                    const match = status === 'all' || item.getAttribute('data-status') === status;
                    item.classList.toggle('hidden', !match);
                    if (match) visible++;
                });

                const counter = counterId ? document.getElementById(counterId) : null;
                if (counter) counter.textContent = visible;

                const empty = emptyId ? document.getElementById(emptyId) : null;
                if (empty) empty.classList.toggle('hidden', visible > 0);
            });
        });
    });

    // 8. Admin Table Search & Filter
    const searchInput = document.getElementById('laporan-search');
    const statusSelect = document.getElementById('laporan-status-filter');
    const katSelect = document.getElementById('laporan-category-filter');
    const filterItems = document.querySelectorAll('[data-filter-item]');
    const emptyFilter = document.getElementById('laporan-empty-filter');

    const applyTableFilter = () => {
        if (!filterItems.length) return;
        const q = (searchInput?.value || '').trim().toLowerCase();
        const st = statusSelect?.value || 'all';
        const kat = katSelect?.value || 'all';
        let visible = 0;

        filterItems.forEach((el) => {
            const hay = (el.getAttribute('data-search') || '').toLowerCase();
            const rSt = el.getAttribute('data-status') || '';
            const rKat = el.getAttribute('data-category') || '';
            const show = (!q || hay.includes(q)) && (st === 'all' || rSt === st) && (kat === 'all' || rKat === kat);
            el.classList.toggle('hidden', !show);
            if (show) visible++;
        });

        if (emptyFilter) emptyFilter.classList.toggle('hidden', visible > 0);
    };

    searchInput?.addEventListener('input', applyTableFilter);
    statusSelect?.addEventListener('change', applyTableFilter);
    katSelect?.addEventListener('change', applyTableFilter);

    // 9. Admin Master Tabs
    document.querySelectorAll('[data-tab-trigger]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-tab-trigger');
            document.querySelectorAll('[data-tab-trigger]').forEach((b) => {
                const active = b === btn;
                b.classList.toggle('border-brand', active);
                b.classList.toggle('text-brand', active);
                b.classList.toggle('border-transparent', !active);
                b.classList.toggle('text-slate-500', !active);
            });
            document.querySelectorAll('[data-tab-panel]').forEach((panel) => {
                panel.classList.toggle('hidden', panel.getAttribute('data-tab-panel') !== target);
            });
        });
    });

    // 10. Demo Login Role Routing + Demo Forms
    const loginForm = document.getElementById('siperkas-login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const email = (document.getElementById('email')?.value || '').toLowerCase();
            let targetUrl = loginForm.getAttribute('data-url-mahasiswa');
            let label = 'Mahasiswa';

            if (email.includes('admin')) {
                targetUrl = loginForm.getAttribute('data-url-admin');
                label = 'Admin';
            } else if (email.includes('hendra') || email.includes('agus') || email.includes('petugas')) {
                targetUrl = loginForm.getAttribute('data-url-petugas');
                label = 'Petugas';
            }

            window.showToast(`Berhasil masuk sebagai ${label}!`, 'success');
            setTimeout(() => { window.location.href = targetUrl; }, 600);
        });
    }

    document.querySelectorAll('[data-demo-form]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const msg = form.getAttribute('data-demo-message') || 'Data berhasil disimpan (simulasi tampilan).';
            const redirect = form.getAttribute('data-demo-redirect');
            window.showToast(msg, 'success');
            if (redirect) {
                setTimeout(() => { window.location.href = redirect; }, 650);
            }
        });
    });

    document.querySelectorAll('[data-demo-action]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const msg = btn.getAttribute('data-demo-action');
            const type = btn.getAttribute('data-demo-type') || 'success';
            window.showToast(msg, type);
            const modal = btn.closest('[data-modal]');
            if (modal) closeModalEl(modal);
        });
    });
});
