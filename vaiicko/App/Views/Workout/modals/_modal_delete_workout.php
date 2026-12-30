<?php

/** @var \App\Models\Workout $workout */
/** @var \Framework\Support\LinkGenerator $link */
?>

<dialog class="modal" id="deleteWorkoutModal-<?= e((string)$workout->id) ?>">
    <div class="modal-header">
        <h2>Odstrániť tréning</h2>
        <button type="button" class="modal-close" data-modal-close>
            &times;
        </button>
    </div>
    <form action="<?= $link->url('workout.delete_workout') ?>" method="POST">
        <input type="hidden" name="id" value="<?= e((string)$workout->id) ?>">
        <div class="modal-body">
            <p>Naozaj chcete odstrániť tréning „<?= e($workout->name) ?>“?</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="modal-button" data-modal-close>
                Zrušiť
            </button>
            <button type="submit" class="modal-button danger">
                Odstrániť tréning
            </button>
        </div>
    </form>
</dialog>