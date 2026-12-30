
<?php

/** @var \App\Models\Workout $workout */
?>

<dialog class="modal" id="workoutDetail-<?= e((string)$workout->id) ?>">
    <div class="modal-header">
        <span>DETAIL TRÉNINGU</span>
        <h2><?= e($workout->name) ?></h2>
    </div>
    <div class="modal-body">
        <p><?= e($workout->description ?? '') ?></p>
        <button type="button" class="modal-button" data-modal-close>Zavrieť</button>

        <?php foreach($exercises as $exercise): ?>
            <div class="exercise-tags">
                <h3><?= e($exercise->name)?></h3>
            </div>
        <?php endforeach; ?>
    </div>
</dialog>