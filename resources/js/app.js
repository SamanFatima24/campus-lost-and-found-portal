document.addEventListener('DOMContentLoaded', () => {
    initDropdowns();
    initMobileMenus();
    initModals();
    initDismissibles();
    initPasswordToggles();
    initImageUploadPreviews();
    initItemPhotoFallbacks();
    initCopyButtons();
    initTabs();
    initReportTypeSwitcher();
    initPreviewToastActions();
});

function initDropdowns() {
    const triggers = document.querySelectorAll('[data-dropdown-toggle]');

    const closeAll = (exceptId = null) => {
        document.querySelectorAll('[data-dropdown-menu]').forEach((menu) => {
            if (!exceptId || menu.id !== exceptId) {
                menu.classList.add('hidden');
            }
        });
        triggers.forEach((btn) => {
            const target = btn.getAttribute('data-dropdown-toggle');
            if (!exceptId || target !== exceptId) {
                btn.setAttribute('aria-expanded', 'false');
            }
        });
    };

    triggers.forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const targetId = btn.getAttribute('data-dropdown-toggle');
            const menu = document.getElementById(targetId);
            if (!menu) return;

            const isHidden = menu.classList.contains('hidden');
            closeAll(isHidden ? targetId : null);
            menu.classList.toggle('hidden', !isHidden);
            btn.setAttribute('aria-expanded', String(isHidden));
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('[data-dropdown-menu]') && !e.target.closest('[data-dropdown-toggle]')) {
            closeAll();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAll();
        }
    });
}

function initMobileMenus() {
    document.querySelectorAll('[data-collapse-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-collapse-toggle');
            const target = document.getElementById(targetId);
            if (!target) return;

            const isHidden = target.classList.contains('hidden');
            target.classList.toggle('hidden', !isHidden);
            btn.setAttribute('aria-expanded', String(isHidden));
        });
    });
}

function initModals() {
    let lastFocused = null;

    const openModal = (id) => {
        const modal = document.getElementById(id);
        if (!modal) return;
        lastFocused = document.activeElement;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        const focusTarget = modal.querySelector('input:not([type="hidden"]), select, textarea, button:not([data-modal-close])');
        if (focusTarget) {
            setTimeout(() => focusTarget.focus(), 30);
        }
    };

    const closeModal = (modal) => {
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        const anyOpen = document.querySelector('[data-modal].flex');
        if (!anyOpen) {
            document.body.classList.remove('overflow-hidden');
        }
        if (lastFocused && typeof lastFocused.focus === 'function') {
            lastFocused.focus();
            lastFocused = null;
        }
    };

    document.addEventListener('click', (e) => {
        const openBtn = e.target.closest('[data-modal-open]');
        if (openBtn) {
            e.preventDefault();
            const modalId = openBtn.getAttribute('data-modal-open');
            const modalTitle = openBtn.getAttribute('data-modal-title');
            const modalSubtitle = openBtn.getAttribute('data-modal-subtitle');
            const categoryName = openBtn.getAttribute('data-category-name');
            const categoryShort = openBtn.getAttribute('data-category-short');
            const categoryUpdateUrl = openBtn.getAttribute('data-category-update-url');
            const itemStatus = openBtn.getAttribute('data-item-status');
            const itemStatusUrl = openBtn.getAttribute('data-item-status-url');
            const modal = document.getElementById(modalId);
            if (modal) {
                if (modalTitle) {
                    const titleEl = modal.querySelector('[data-modal-dynamic-title]');
                    if (titleEl) titleEl.textContent = modalTitle;
                }
                const subEl = modal.querySelector('[data-modal-dynamic-subtitle]');
                if (subEl && modalSubtitle !== null) {
                    subEl.textContent = modalSubtitle;
                    subEl.classList.toggle('hidden', !modalSubtitle.trim());
                }
                if (categoryName !== null) {
                    const catInput = modal.querySelector('#edit-cat-name');
                    if (catInput) catInput.value = categoryName;
                }
                if (categoryShort !== null) {
                    const shortInput = modal.querySelector('#edit-cat-short');
                    if (shortInput) shortInput.value = categoryShort;
                }
                if (categoryUpdateUrl !== null) {
                    const editForm = modal.querySelector('#edit-category-form');
                    if (editForm) editForm.action = categoryUpdateUrl;
                }
                if (itemStatus !== null) {
                    const statusSelect = modal.querySelector('#moderation-item-status');
                    if (statusSelect) statusSelect.value = itemStatus;
                }
                if (itemStatusUrl !== null) {
                    const statusForm = modal.querySelector('#update-item-status-form');
                    if (statusForm) statusForm.action = itemStatusUrl;
                }
            }
            openModal(modalId);
            return;
        }

        const closeBtn = e.target.closest('[data-modal-close]');
        if (closeBtn) {
            e.preventDefault();
            closeModal(closeBtn.closest('[data-modal]'));
            return;
        }

        const backdrop = e.target.matches('[data-modal]') ? e.target : null;
        if (backdrop) {
            closeModal(backdrop);
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('[data-modal].flex').forEach(closeModal);
        }
    });
}

function initDismissibles() {
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-dismiss-target]');
        if (!btn) return;
        const targetId = btn.getAttribute('data-dismiss-target');
        const el = targetId ? document.getElementById(targetId) : btn.closest('[data-alert]');
        if (el) {
            el.classList.add('opacity-0', 'transition-opacity', 'duration-200');
            setTimeout(() => el.remove(), 200);
        }
    });
}

function initPasswordToggles() {
    document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-password-toggle');
            const input = document.getElementById(targetId);
            if (!input) return;

            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-pressed', String(show));

            const showIcon = btn.querySelector('[data-icon-show]');
            const hideIcon = btn.querySelector('[data-icon-hide]');
            if (showIcon && hideIcon) {
                showIcon.classList.toggle('hidden', show);
                hideIcon.classList.toggle('hidden', !show);
            }
        });
    });
}

function initImageUploadPreviews() {
    const MAX_BYTES = 5 * 1024 * 1024;

    document.querySelectorAll('[data-image-upload]').forEach((wrapper) => {
        const input = wrapper.querySelector('input[type="file"]');
        const dropzone = wrapper.querySelector('label[for]');
        const previewBox = wrapper.querySelector('[data-upload-preview]');
        const previewImg = wrapper.querySelector('[data-upload-img]');
        const fileNameEl = wrapper.querySelector('[data-upload-filename]');
        const clearBtn = wrapper.querySelector('[data-upload-clear]');
        const placeholder = wrapper.querySelector('[data-upload-placeholder]');

        if (!input || !previewBox || !previewImg) return;

        const reset = () => {
            input.value = '';
            previewImg.src = '';
            previewBox.classList.add('hidden');
            if (placeholder) placeholder.classList.remove('hidden');
            if (fileNameEl) fileNameEl.textContent = '';
        };

        const handleFile = (file) => {
            if (!file) {
                reset();
                return;
            }

            if (!file.type.startsWith('image/')) {
                showToast('Please select a valid image file (PNG, JPG, or WEBP).', 'error');
                reset();
                return;
            }
            if (file.size > MAX_BYTES) {
                showToast('Image exceeds the 5 MB limit. Please choose a smaller file.', 'error');
                reset();
                return;
            }

            const reader = new FileReader();
            reader.onload = (ev) => {
                previewImg.src = ev.target?.result || '';
                previewBox.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
                if (fileNameEl) {
                    const sizeKb = Math.round(file.size / 1024);
                    fileNameEl.textContent = `${file.name} (${sizeKb} KB)`;
                }
            };
            reader.readAsDataURL(file);
        };

        input.addEventListener('change', () => {
            handleFile(input.files && input.files[0]);
        });

        if (dropzone) {
            ['dragenter', 'dragover'].forEach((evt) => {
                dropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    dropzone.classList.add('border-smiu-maroon-500', 'bg-smiu-maroon-50/50');
                });
            });
            ['dragleave', 'drop'].forEach((evt) => {
                dropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    dropzone.classList.remove('border-smiu-maroon-500', 'bg-smiu-maroon-50/50');
                });
            });
            dropzone.addEventListener('drop', (e) => {
                const file = e.dataTransfer?.files?.[0];
                if (file) {
                    try {
                        const dt = new DataTransfer();
                        dt.items.add(file);
                        input.files = dt.files;
                    } catch {
                        // Fallback if DataTransfer assignment is unsupported
                    }
                    handleFile(file);
                }
            });
        }

        if (clearBtn) {
            clearBtn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                reset();
            });
        }
    });
}

function initItemPhotoFallbacks() {
    document.querySelectorAll('[data-item-photo]').forEach((image) => {
        const fallback = image.parentElement.querySelector('[data-item-photo-fallback]');
        if (!fallback) return;

        const showFallback = () => {
            image.classList.add('hidden');
            fallback.classList.remove('hidden');
        };

        image.addEventListener('error', showFallback, { once: true });
        if (image.complete && image.naturalWidth === 0) {
            showFallback();
        }
    });
}

function initCopyButtons() {
    document.addEventListener('click', async (e) => {
        const btn = e.target.closest('[data-copy-text]');
        if (!btn) return;
        const text = btn.getAttribute('data-copy-text');
        if (!text) return;

        try {
            await navigator.clipboard.writeText(text);
            const label = btn.querySelector('[data-copy-label]');
            if (label) {
                const original = label.textContent;
                label.textContent = 'Copied!';
                setTimeout(() => {
                    label.textContent = original;
                }, 1600);
            } else {
                showToast(`Copied "${text}" to clipboard.`, 'success');
            }
        } catch {
            showToast('Copy failed. Please copy manually.', 'warning');
        }
    });
}

function initTabs() {
    document.querySelectorAll('[data-tab-group]').forEach((group) => {
        const buttons = group.querySelectorAll('[data-tab-target]');
        const items = group.querySelectorAll('[data-filter-status]');
        const emptyEl = group.querySelector('[data-filter-empty]');

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.getAttribute('data-tab-target');

                buttons.forEach((b) => {
                    const active = b.getAttribute('data-tab-target') === target;
                    b.setAttribute('aria-pressed', String(active));
                    b.classList.toggle('bg-smiu-maroon-700', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('bg-white', !active);
                    b.classList.toggle('text-slate-600', !active);
                    b.classList.toggle('ring-1', !active);
                    b.classList.toggle('ring-slate-200', !active);
                });

                let visibleCount = 0;
                items.forEach((el) => {
                    const status = el.getAttribute('data-filter-status');
                    const show = target === 'all' || status === target;
                    el.classList.toggle('hidden', !show);
                    if (show) visibleCount++;
                });

                if (emptyEl) {
                    emptyEl.classList.toggle('hidden', visibleCount > 0);
                }
            });
        });
    });
}

function initReportTypeSwitcher() {
    const radios = document.querySelectorAll('[data-report-type-radio]');
    const verificationBlock = document.querySelector('[data-verification-question-block]');
    const dateLabel = document.querySelector('[data-report-date-label]');
    const locationLabel = document.querySelector('[data-report-location-label]');

    if (!radios.length) return;

    const update = () => {
        const checked = document.querySelector('[data-report-type-radio]:checked');
        const val = checked ? checked.value : 'lost';

        if (verificationBlock) {
            const heading = verificationBlock.querySelector('[data-verification-heading]');
            const hint = verificationBlock.querySelector('[data-verification-hint]');
            if (heading && hint) {
                if (val === 'found') {
                    heading.textContent = 'Claim Verification Question (Recommended for Found Items)';
                    hint.textContent = 'Ask a detail only the true owner would know (e.g., lockscreen wallpaper, keychain color, inside pocket contents).';
                } else {
                    heading.textContent = 'Hidden Identifying Detail (Optional for Lost Items)';
                    hint.textContent = 'Record a private mark or serial detail to help campus staff confirm matches when your item is turned in.';
                }
            }
        }
        if (dateLabel) {
            dateLabel.textContent = val === 'found' ? 'Date Found *' : 'Date Lost *';
        }
        if (locationLabel) {
            locationLabel.textContent = val === 'found' ? 'Campus Location Where Found *' : 'Last Seen Campus Location *';
        }
    };

    radios.forEach((r) => r.addEventListener('change', update));
    update();
}

function initPreviewToastActions() {
    document.addEventListener('submit', (e) => {
        const form = e.target.closest('[data-preview-form]');
        if (!form) return;
        e.preventDefault();
        const submitter = e.submitter;
        const message =
            (submitter && submitter.getAttribute('data-preview-action-message')) ||
            form.getAttribute('data-preview-message') ||
            'Action previewed in frontend mode.';
        const tone = (submitter && submitter.getAttribute('data-preview-tone')) || 'success';

        const modal = form.closest('[data-modal]');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }
        showToast(message, tone);
    });
}

function showToast(message, type = 'info') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.setAttribute('aria-live', 'polite');
        container.className = 'fixed right-4 bottom-4 z-50 flex max-w-sm flex-col gap-2';
        document.body.appendChild(container);
    }

    const styles = {
        success: 'border-heritage-green-200 bg-heritage-green-50 text-heritage-green-900',
        error: 'border-rose-200 bg-rose-50 text-rose-900',
        warning: 'border-amber-200 bg-amber-50 text-amber-900',
        info: 'border-smiu-maroon-200 bg-smiu-maroon-50 text-smiu-maroon-900',
    };

    const toast = document.createElement('div');
    toast.className = `flex items-start justify-between gap-3 rounded-xl border px-4 py-3 text-sm font-medium shadow-lg ${styles[type] || styles.info}`;
    toast.innerHTML = `
        <span></span>
        <button type="button" class="ml-2 text-xs font-semibold opacity-70 hover:opacity-100" aria-label="Close">&times;</button>
    `;
    toast.querySelector('span').textContent = message;
    toast.querySelector('button').addEventListener('click', () => toast.remove());

    container.appendChild(toast);
    setTimeout(() => toast.remove(), 4200);
}
