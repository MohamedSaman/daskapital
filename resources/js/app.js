/**
 * Color Scheme Toggle (following modern-web-guidance dark-mode-toggle):
 * - Meta tag <meta name="color-scheme"> controls CSS light/dark variants.
 * - Stores literal "light" or "dark" only when overriding the OS preference;
 *   removes stored override when returning to OS preference.
 */
function getSystemScheme() {
    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
}

function getRenderedScheme() {
    const meta = document.querySelector('meta[name="color-scheme"]');
    const content = meta ? meta.getAttribute('content') : 'light dark';
    if (content === 'dark' || content === 'light') {
        return content;
    }
    return getSystemScheme();
}

window.toggleColorScheme = function () {
    const meta = document.querySelector('meta[name="color-scheme"]');
    if (!meta) return;

    const target = getRenderedScheme() === 'dark' ? 'light' : 'dark';
    const system = getSystemScheme();

    if (target !== system) {
        try {
            localStorage.setItem('color-scheme', target);
        } catch (_) {}
        meta.setAttribute('content', target);
    } else {
        try {
            localStorage.removeItem('color-scheme');
        } catch (_) {}
        meta.setAttribute('content', 'light dark');
    }
};

window.addEventListener('storage', (event) => {
    if (event.key === 'color-scheme') {
        const meta = document.querySelector('meta[name="color-scheme"]');
        if (meta) {
            meta.setAttribute('content', event.newValue || 'light dark');
        }
    }
});

/**
 * Native <dialog closedby="any"> light-dismiss fallback for browsers without closedBy
 * (e.g., Safari). Uses pointerdown + pointerup outside bounding rect so text selection
 * dragging onto backdrop does not accidentally close the dialog.
 */
function initDialogFallbacks() {
    if ('closedBy' in HTMLDialogElement.prototype) {
        return;
    }

    const isOutside = (event, dialog) => {
        const rect = dialog.getBoundingClientRect();
        return (
            event.clientX < rect.left ||
            event.clientX > rect.right ||
            event.clientY < rect.top ||
            event.clientY > rect.bottom
        );
    };

    document.querySelectorAll('dialog[closedby="any"]').forEach((dialog) => {
        if (dialog.dataset.lightDismissBound === '1') return;
        dialog.dataset.lightDismissBound = '1';

        let pressedOutside = false;
        dialog.addEventListener('pointerdown', (e) => {
            pressedOutside = isOutside(e, dialog);
        });
        dialog.addEventListener('pointerup', (e) => {
            if (pressedOutside && isOutside(e, dialog)) {
                dialog.close();
            }
            pressedOutside = false;
        });
    });
}

document.addEventListener('DOMContentLoaded', initDialogFallbacks);
document.addEventListener('livewire:navigated', initDialogFallbacks);

/**
 * Native <dialog> modal helpers for Profile & Consultation modals.
 */
window.openNativeModal = function (id) {
    const dialog = document.getElementById(id);
    if (dialog && typeof dialog.showModal === 'function' && !dialog.open) {
        dialog.showModal();
    }
};

window.closeNativeModal = function (id) {
    const dialog = document.getElementById(id);
    if (dialog && dialog.open) {
        dialog.close();
    }
};

window.openConsultationModal = function (topic, blueprint = null) {
    if (window.Livewire) {
        window.Livewire.dispatch('open-consultation', {
            topic: topic || 'Cloud Bookkeeping & Xero Discovery',
            blueprint: blueprint,
        });
    }
    window.openNativeModal('consultation-dialog');
};
