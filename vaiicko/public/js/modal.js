document.querySelectorAll("[data-modal-open]").forEach((button) => {
    const modalId = button.dataset.modalOpen?.trim();
    const modal = modalId ? document.getElementById(modalId) : null;

    if (!(modal instanceof HTMLDialogElement)) {
        console.error(`Modal "${modalId ?? ""}" sa nenašiel alebo nie je element <dialog>.`);
        return;
    }

    button.addEventListener("click", () => {
        if (!modal.open) {
            modal.showModal();
        }
    });
});

document.querySelectorAll("[data-modal-close]").forEach((button) => {
    button.addEventListener("click", () => {
        const modal = button.closest("dialog");

        if (!(modal instanceof HTMLDialogElement)) {
            console.error("Tlačidlo na zatvorenie modalu musí byť vo vnútri elementu <dialog>.");
            return;
        }

        if (modal.open) {
            modal.close();
        }
    });
});

document.querySelectorAll("dialog").forEach((modal) => {
    modal.addEventListener("click", (event) => {
        if (event.target === modal) {
            modal.close();
        }
    });
});


document.querySelectorAll('.exercise-checkbox').forEach(checkbox => {

    checkbox.addEventListener('change', function () {

        const exerciseItem = this.closest('.exercise-item');

        const inputs = exerciseItem.querySelectorAll(
            '.exercise-parameters input'
        );

        inputs.forEach(input => {
            input.disabled = !this.checked;
        });

    });

});