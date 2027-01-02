document.addEventListener('DOMContentLoaded', () => {
    // 1. Light / Dark Theme Toggle (Matahari & Bulan)
    const normalizeTheme = (val) => (val === 'dark' || val === 'slate' ? 'dark' : 'light');
    let currentTheme = normalizeTheme(localStorage.getItem('siperkas_theme') || 'light');

    const applyTheme = (theme) => {
        currentTheme = normalizeTheme(theme);
        document.documentElement.setAttribute('data-theme', currentTheme);
        document.body.setAttribute('data-theme', currentTheme);
        localStorage.setItem('siperkas_theme', currentTheme);

        document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
            const isDark = currentTheme === 'dark';
            btn.querySelector('[data-theme-icon="sun"]')?.classList.toggle('hidden', !isDark);
            btn.querySelector('[data-theme-icon="moon"]')?.classList.toggle('hidden', isDark);
            btn.setAttribute('title', isDark ? 'Ganti ke tampilan terang' : 'Ganti ke tampilan gelap');
        });
    };

    applyTheme(currentTheme);

    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const next = currentTheme === 'dark' ? 'light' : 'dark';
            applyTheme(next);
            window.showToast(next === 'dark' ? 'Tampilan gelap diaktifkan.' : 'Tampilan terang diaktifkan.', 'info');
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

    // 3. Avatar Dropdown (Profil & Logout)
    const avatarBtn = document.getElementById('avatar-dropdown-btn');
    const avatarMenu = document.getElementById('avatar-dropdown-menu');
    const avatarWrap = document.getElementById('avatar-dropdown');
    if (avatarBtn && avatarMenu) {
        const setDropdown = (open) => {
            avatarMenu.classList.toggle('hidden', !open);
            avatarBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        };
        avatarBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            setDropdown(avatarMenu.classList.contains('hidden'));
        });
        document.addEventListener('click', (e) => {
            if (avatarWrap && !avatarWrap.contains(e.target)) setDropdown(false);
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') setDropdown(false);
        });
    }

    // 4. Dismissible Flash Notifications
    document.querySelectorAll('[data-dismiss-alert]').forEach((btn) => {
        btn.addEventListener('click', () => btn.closest('[data-flash-alert]')?.remove());
    });

    // 5. Password Visibility Toggle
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

    // 6. Image Upload Preview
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

    // 7. Toast Notification Helper (Global untuk semua aksi kecuali cancel)
    window.showToast = (message, type = 'success') => {
        const container = document.getElementById('toast-container');
        if (!container || !message) return;

        const styles = {
            success: 'bg-emerald-600 text-white border border-emerald-500/40',
            info: 'bg-slate-800 text-white border border-slate-700',
            error: 'bg-rose-600 text-white border border-rose-500/40',
            danger: 'bg-rose-600 text-white border border-rose-500/40',
        };
        const icons = {
            success: '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />',
            error: '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />',
            danger: '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />',
            info: '<path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />',
        };

        const toast = document.createElement('div');
        toast.className = `pointer-events-auto px-4 py-3 rounded-xl shadow-xl text-xs sm:text-sm font-medium flex items-center justify-between gap-3 transition-all duration-300 fade-in ${styles[type] || styles.success}`;

        const left = document.createElement('div');
        left.className = 'flex items-center gap-2.5 min-w-0';
        left.innerHTML = `<svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">${icons[type] || icons.success}</svg>`;

        const textSpan = document.createElement('span');
        textSpan.className = 'leading-snug';
        textSpan.textContent = message;
        left.appendChild(textSpan);

        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'opacity-75 hover:opacity-100 text-base leading-none shrink-0 cursor-pointer';
        closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
        closeBtn.textContent = '×';

        const dismiss = () => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(6px)';
            setTimeout(() => toast.remove(), 250);
        };
        closeBtn.addEventListener('click', dismiss);

        toast.appendChild(left);
        toast.appendChild(closeBtn);
        container.appendChild(toast);

        setTimeout(dismiss, 3800);
    };

    // Auto-trigger toast dari Laravel session flash (login, register, logout, CRUD, profil, error)
    const flashEl = document.getElementById('flash-toast-data');
    if (flashEl) {
        try {
            const list = JSON.parse(flashEl.getAttribute('data-toasts') || '[]');
            list.forEach((item, idx) => {
                setTimeout(() => window.showToast(item.message, item.type), idx * 180);
            });
        } catch (e) {}
    }

    // 8. Generic Modal Controls + Unified Delete Confirmation Modal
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
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('[data-modal]').forEach((m) => closeModalEl(m));
        }
    });

    const globalDeleteForm = document.getElementById('global-delete-form');
    const confirmDeleteBtn = document.getElementById('confirm-delete-btn');
    const deleteTitleEl = document.getElementById('delete-modal-title');
    let pendingDeleteTarget = null;

    // Real DELETE confirmation modal
    document.querySelectorAll('[data-confirm-delete]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const url = btn.getAttribute('data-delete-url');
            const title = btn.getAttribute('data-delete-title') || 'data ini';
            if (deleteTitleEl) deleteTitleEl.textContent = `"${title}"`;
            if (globalDeleteForm && url) {
                globalDeleteForm.action = url;
                globalDeleteForm.classList.remove('hidden');
                confirmDeleteBtn?.classList.add('hidden');
            }
            openModalById('delete-modal');
        });
    });

    // Demo delete fallback (for pages not yet integrated before Stage 4)
    document.querySelectorAll('[data-open-delete]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const title = btn.getAttribute('data-report-title') || 'laporan ini';
            const targetId = btn.getAttribute('data-row-id');
            pendingDeleteTarget = targetId ? document.getElementById(targetId) : null;
            if (deleteTitleEl) deleteTitleEl.textContent = `"${title}"`;
            globalDeleteForm?.classList.add('hidden');
            confirmDeleteBtn?.classList.remove('hidden');
            openModalById('delete-modal');
        });
    });

    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', () => {
            if (pendingDeleteTarget) pendingDeleteTarget.remove();
            pendingDeleteTarget = null;
            closeModalEl(document.getElementById('delete-modal'));
            window.showToast('Laporan berhasil dihapus (simulasi).', 'danger');
        });
    }

    // 9. Form Submit Loading State (Double-submit protection)
    document.querySelectorAll('form').forEach((form) => {
        form.addEventListener('submit', () => {
            if ((form.method || 'get').toLowerCase() === 'get') return;
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-70', 'cursor-wait');
                if (submitBtn.textContent.trim().length > 0) {
                    submitBtn.dataset.origText = submitBtn.innerHTML;
                    submitBtn.innerHTML = `<span class="inline-flex items-center gap-1.5"><svg class="w-3.5 h-3.5 animate-spin" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/></svg><span>Memproses...</span></span>`;
                }
            }
        });
    });

    // 10. Status Donut Chart Hover Interactivity (Semua Dashboard)
    document.querySelectorAll('[data-status-chart]').forEach((chart) => {
        const total = chart.getAttribute('data-total') || '0';
        const defaultLabel = Number(total) > 0 ? (chart.getAttribute('data-default-label') || 'Total') : 'Belum ada data';
        const centerValue = chart.querySelector('[data-chart-center-value]');
        const centerLabel = chart.querySelector('[data-chart-center-label]');
        const slices = chart.querySelectorAll('[data-chart-slice]');
        const legends = chart.querySelectorAll('[data-chart-legend]');

        const highlight = (key, label, count) => {
            if (centerValue) centerValue.textContent = count;
            if (centerLabel) centerLabel.textContent = label;
            slices.forEach((s) => {
                const match = s.getAttribute('data-chart-slice') === key;
                s.style.opacity = match ? '1' : '0.32';
                s.setAttribute('stroke-width', match ? '25' : '22');
            });
        };

        const reset = () => {
            if (centerValue) centerValue.textContent = total;
            if (centerLabel) centerLabel.textContent = defaultLabel;
            slices.forEach((s) => {
                s.style.opacity = '1';
                s.setAttribute('stroke-width', '22');
            });
        };

        slices.forEach((s) => {
            s.addEventListener('mouseenter', () => highlight(
                s.getAttribute('data-chart-slice'),
                s.getAttribute('data-chart-label'),
                s.getAttribute('data-chart-count'),
                s.getAttribute('data-chart-pct')
            ));
            s.addEventListener('mouseleave', reset);
        });

        legends.forEach((l) => {
            l.addEventListener('mouseenter', () => highlight(
                l.getAttribute('data-chart-legend'),
                l.getAttribute('data-chart-label'),
                l.getAttribute('data-chart-count'),
                l.getAttribute('data-chart-pct')
            ));
            l.addEventListener('mouseleave', reset);
        });
    });

    // 11. Cascading Gedung -> Lantai Picker (Ruangan diisi manual)
    document.querySelectorAll('[data-lokasi-picker]').forEach((picker) => {
        const gedungSelect = picker.querySelector('[data-lokasi-gedung]');
        const lantaiSelect = picker.querySelector('[data-lokasi-lantai]');
        if (!gedungSelect || !lantaiSelect) return;

        let list = [];
        try {
            list = JSON.parse(picker.getAttribute('data-lokasi-list') || '[]');
        } catch (e) {
            list = [];
        }

        const renderLantai = (gedung, preselectId = '') => {
            lantaiSelect.innerHTML = '';
            if (!gedung) {
                lantaiSelect.disabled = true;
                const opt = document.createElement('option');
                opt.value = '';
                opt.textContent = '-- Pilih Gedung dulu --';
                lantaiSelect.appendChild(opt);
                return;
            }

            const matches = list.filter((item) => item.gedung === gedung);
            lantaiSelect.disabled = matches.length === 0;

            if (matches.length === 1 && (matches[0].lantai === '-' || matches[0].lantai === '')) {
                const opt = document.createElement('option');
                opt.value = matches[0].id;
                opt.textContent = matches[0].lantai_label || 'Tidak ada lantai (-)';
                opt.selected = true;
                lantaiSelect.appendChild(opt);
                return;
            }

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = matches.length ? '-- Pilih Lantai --' : '-- Tidak ada lantai --';
            lantaiSelect.appendChild(placeholder);

            matches.forEach((item) => {
                const opt = document.createElement('option');
                opt.value = item.id;
                opt.textContent = item.lantai_label || item.lantai;
                if (preselectId && String(item.id) === String(preselectId)) {
                    opt.selected = true;
                }
                lantaiSelect.appendChild(opt);
            });
        };

        gedungSelect.addEventListener('change', () => {
            renderLantai(gedungSelect.value, '');
        });
    });
});
