<?php
/** @var \Framework\Support\LinkGenerator $link */
?>

<dialog class="modal" id="assignExerciseModal">

    <div class="modal-header">
        <h2>Priradiť cvičenia k tréningu</h2>

        <button type="button" class="modal-close" data-modal-close>
            &times;
        </button>
    </div>

    <form action="<?= $link->url('workout.assign_exercise') ?>" method="post">

        <div class="modal-body">

            <?php foreach ($exercises as $exercise): ?>

                <div class="exercise-item">

                    <label>
                        <input type="checkbox" class="exercise-checkbox" name="exercises[<?= $exercise->id ?>][selected]" value="1">

                        <?= e($exercise->name) ?>
                    </label>

                    <div class="exercise-parameters">

                        <input type="hidden" name="exercises[<?= $exercise->id ?>][exercise_id]" value="<?= e((string)$exercise->id) ?>" disabled>

                        <label>Série</label>
                        <input type="number" name="exercises[<?= $exercise->id ?>][series]" min="1" max="999"
                                value="3"
                                disabled
                        >

                        <label>Opakovania</label>
                        <input
                                type="number"
                                name="exercises[<?= $exercise->id ?>][repetitions]"
                                min="1"
                                max="999"
                                value="12"
                                disabled
                        >

                        <label>Váha</label>
                        <input
                                type="number"
                                name="exercises[<?= $exercise->id ?>][weight]"
                                min="0"
                                step="0.5"
                                value="0"
                                disabled
                        >

                    </div>

                </div>

            <?php endforeach; ?>

            <input
                    type="hidden"
                    name="workout_id"
                    value="<?= e((string)$workout->id) ?>"
            >

        </div>

        <div class="modal-footer">

            <button type="button" class="modal-button" data-modal-close>
                Zrušiť
            </button>

            <button type="submit" class="modal-button">
                Priradiť cvičenia
            </button>

        </div>

    </form>

</dialog>