<?php

/** @var \App\Models\Workout $workout */
/** @var \Framework\Support\LinkGenerator $link */
?>

<dialog class="modal" id="editWorkout-<?= e((string)$workout->id) ?>">
    <div class="modal-header">
        <h2>Upraviť tréning</h2>
        <button type="button" class="modal-close" data-modal-close>
            &times;
        </button>
    </div>
    <form action="<?= $link->url('workout.edit_workout') ?>" method="POST">
        <input type="hidden" name="id" value="<?= e((string)$workout->id) ?>">
        <div class="modal-body">
            <label for="workout-name-<?= e((string)$workout->id) ?>">Názov tréningu:</label>
            <input type="text" name="name" id="workout-name-<?= e((string)$workout->id) ?>"
                   value="<?= e($workout->name) ?>" maxlength="100" required>

            <label for="workout-description-<?= e((string)$workout->id) ?>">Popis tréningu:</label>
            <textarea name="description" id="workout-description-<?= e((string)$workout->id) ?>"
                      maxlength="500"><?= e($workout->description ?? '') ?></textarea>
        </div>
        <div class="modal-footer">
            <button type="button" class="modal-button" data-modal-close>
                Zrušiť
            </button>
            <button type="submit" class="modal-button primary">
                Uložiť tréning
            </button>
        </div>
    </form>
</dialog>