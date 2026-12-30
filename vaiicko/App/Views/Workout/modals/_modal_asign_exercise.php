<?php
/** @var \Framework\Support\LinkGenerator $link */
?>

<dialog class="modal" id="assignExerciseModal">
    <div class="modal-header">
        <h2>Priradiť cvičenie k tréningu</h2>
        <button type="button" class="modal-close" data-modal-close>
            &times;
        </button>
    </div>
    <form action="<?= $link->url('workout.assign_exercise') ?>" method="post">
        <div class="modal-body">
            <div class="form-group">
                <label for="exercise-select">Vyberte cvičenie:</label>
                <select id="exercise-select" name="exercise_id" required>
                    <?php foreach ($exercises as $exercise): ?>
                        <option value="<?= e((string)$exercise->id) ?>"><?= e($exercise->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <input type="hidden" name="workout_id" value="<?= e((string)$workoutId) ?>">
        </div>
        <div class="modal-footer">
            <button type="button" class="modal-button" data-modal-close>Zrušiť</button>
            <button type="submit" class="modal-button">Priradiť cvičenie</button>
        </div>
    </form>

</dialog>
