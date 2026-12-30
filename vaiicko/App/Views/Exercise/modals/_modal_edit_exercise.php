<?php

/** @var \App\Models\Exercise $exercise */
/** @var \Framework\Support\LinkGenerator $link */
?>

<dialog class="modal" id="editExercise-<?= e((string)$exercise->id) ?>">
    <div class="modal-header">
        <h2>
            Upraviť cvik
        </h2>
        <button type="button" class="modal-close" data-modal-close>
            &times;
        </button>
    </div>
    <form action="<?= $link->url('exercise.edit_exercise') ?>" method="POST">
        <input type="hidden" name="id" value="<?= e((string)$exercise->id) ?>">
        <div class="modal-body">
            <label for="exercise-name-<?= e((string)$exercise->id) ?>">Názov cviku:</label>
            <input type="text" name="name" id="exercise-name-<?= e((string)$exercise->id) ?>"
                   value="<?= e($exercise->name) ?>" required>

            <label for="exercise-description-<?= e((string)$exercise->id) ?>">Popis cviku:</label>
            <textarea name="description" id="exercise-description-<?= e((string)$exercise->id) ?>"><?= e($exercise->description) ?></textarea>
        </div>
        <div class="modal-footer">
            <button type="button" class="modal-button" data-modal-close>
                Zrušiť
            </button>
            <button type="submit" class="modal-button primary">
                Uložiť zmeny
            </button>
        </div>
    </form>
</dialog>