<?php

/** @var \Framework\Support\LinkGenerator $link */
?>

<dialog class="modal" id="workoutModal">
    <div class="modal-header">
        <h2>Nový tréning</h2>
        <button type="button" class="modal-close" data-modal-close>
            &times;
        </button>
    </div>
    <form action="<?= $link->url('workout.create_workout') ?>" method="post">
        <div class="modal-body">
            <div class="form-group">
                <label for="workout-name">Názov tréningu</label>
                <input type="text" id="workout-name" name="name" maxlength="100" required>
            </div>
            <div class="form-group">
                <label for="description">Popis</label>
                <textarea id="workout-description" name="description" maxlength="500"></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="modal-button" data-modal-close>
                Zrušiť
            </button>
            <button type="submit" class="modal-button">
                Uložiť tréning
            </button>
        </div>
    </form>
</dialog>