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
