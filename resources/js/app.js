import '../css/app.css';

document.addEventListener('DOMContentLoaded', () => {
    // Mobile sidebar
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const toggle = document.getElementById('sidebar-toggle');

    const closeSidebar = () => {
        sidebar?.classList.add('-translate-x-full');
        overlay?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    };

    const openSidebar = () => {
        sidebar?.classList.remove('-translate-x-full');
        overlay?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    };

    toggle?.addEventListener('click', () => {
        if (sidebar?.classList.contains('-translate-x-full')) {
            openSidebar();
        } else {
            closeSidebar();
        }
    });

    overlay?.addEventListener('click', closeSidebar);
    sidebar?.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeSidebar));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeSidebar();
    });

    // Delete confirmation modal
    const modal = document.getElementById('confirm-modal');
    const modalTitle = document.getElementById('confirm-title');
    const modalMessage = document.getElementById('confirm-message');
    const confirmButton = document.getElementById('confirm-button');
    let pendingForm = null;

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            pendingForm = form;
            if (modalTitle) modalTitle.textContent = form.dataset.confirmTitle || 'Konfirmasi Hapus';
            if (modalMessage) modalMessage.textContent = form.dataset.confirm;
            modal?.classList.remove('hidden');
        });
    });

    const closeModal = () => {
        modal?.classList.add('hidden');
        pendingForm = null;
    };

    document.getElementById('confirm-cancel')?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (event) => {
        if (event.target === modal) closeModal();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeModal();
    });
    confirmButton?.addEventListener('click', () => {
        if (pendingForm) {
            const form = pendingForm;
            pendingForm = null;
            form.submit();
        }
    });

    // Cover preview
    const coverInput = document.querySelector('[data-cover-input]');
    const coverPreview = document.getElementById('cover-preview');
    const coverPlaceholder = document.getElementById('cover-placeholder');

    coverInput?.addEventListener('change', () => {
        const file = coverInput.files?.[0];
        if (!file || !coverPreview) return;
        const reader = new FileReader();
        reader.onload = (event) => {
            coverPreview.src = event.target.result;
            coverPreview.classList.remove('hidden');
            coverPlaceholder?.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    });

    // Auto-submit quick status change
    document.querySelectorAll('[data-auto-submit]').forEach((element) => {
        element.addEventListener('change', () => element.form?.requestSubmit());
    });

    // Interactive multi-genre selector (book create/edit)
    document.querySelectorAll('[data-genre-selector]').forEach((root) => {
        const options = root.querySelector('[data-genre-options]');
        const selectedBox = root.querySelector('[data-genre-selected]');
        const countBox = root.querySelector('[data-genre-count]');
        const newInput = root.querySelector('[data-genre-new]');
        const addButton = root.querySelector('[data-genre-add]');

        const refresh = () => {
            const checked = [...root.querySelectorAll('[data-genre-checkbox]:checked')];

            root.querySelectorAll('[data-genre-checkbox]').forEach((checkbox) => {
                checkbox.nextElementSibling?.classList.toggle('genre-chip-active', checkbox.checked);
            });

            selectedBox.innerHTML = '';
            checked.forEach((checkbox) => {
                const chip = document.createElement('button');
                chip.type = 'button';
                chip.className = 'inline-flex items-center gap-1.5 rounded-full bg-brand-600 px-3 py-1 text-xs font-semibold text-white shadow-sm transition hover:bg-brand-700';
                const label = document.createElement('span');
                label.textContent = checkbox.value;
                const remove = document.createElement('span');
                remove.setAttribute('aria-hidden', 'true');
                remove.textContent = '×';
                chip.append(label, remove);
                chip.title = 'Hapus ' + checkbox.value;
                chip.addEventListener('click', () => {
                    checkbox.checked = false;
                    refresh();
                });
                selectedBox.appendChild(chip);
            });

            countBox.textContent = checked.length + ' genre dipilih';
        };

        root.addEventListener('change', (event) => {
            if (event.target.matches('[data-genre-checkbox]')) refresh();
        });

        const addGenre = () => {
            const name = (newInput?.value || '').trim().replace(/\s+/g, ' ');
            if (!name || !options) return;

            const existing = [...root.querySelectorAll('[data-genre-checkbox]')]
                .find((checkbox) => checkbox.value.toLowerCase() === name.toLowerCase());

            if (existing) {
                existing.checked = true;
            } else {
                const label = document.createElement('label');
                label.className = 'cursor-pointer';
                const checkbox = document.createElement('input');
                checkbox.type = 'checkbox';
                checkbox.name = 'genres[]';
                checkbox.value = name;
                checkbox.className = 'sr-only';
                checkbox.dataset.genreCheckbox = '';
                checkbox.checked = true;
                const span = document.createElement('span');
                span.className = 'genre-chip';
                span.textContent = name;
                label.append(checkbox, span);
                options.appendChild(label);
            }

            newInput.value = '';
            refresh();
        };

        addButton?.addEventListener('click', addGenre);
        newInput?.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                addGenre();
            }
        });

        refresh();
    });

    // Visual toggle for multi-genre filter chips
    document.querySelectorAll('[data-genre-filter]').forEach((container) => {
        const root = container.closest('form');
        const countBox = root?.querySelector('[data-genre-filter-count]');

        const refresh = () => {
            const checkboxes = [...container.querySelectorAll('[data-genre-filter-checkbox]')];
            checkboxes.forEach((checkbox) => {
                checkbox.nextElementSibling?.classList.toggle('genre-chip-active', checkbox.checked);
            });
            if (countBox) countBox.textContent = checkboxes.filter((c) => c.checked).length + ' dipilih';
        };

        container.addEventListener('change', (event) => {
            if (event.target.matches('[data-genre-filter-checkbox]')) refresh();
        });
        refresh();
    });
});
