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
});
