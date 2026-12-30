<?php

/** @var \Framework\Support\LinkGenerator $link */
?>

<div class="exercise-page-header">
    <h1 class="exercise-page-title">Cviky</h1>
    <?php if ($user->isLoggedIn()): ?>
        <button
                type="button"
                class="add-exercise-button"
                data-modal-open="exerciseModal">
            Pridať nový cvik
        </button>
    <?php endif; ?>
</div>

<div class="exercise-container">
    <?php if ($exercises === []): ?>
        <p>Zatiaľ nemáte uložené žiadne cviky.</p>
    <?php endif; ?>

    <?php foreach ($exercises as $exercise): ?>
        <article class="exercise-card">
            <div class="exercise-info">
                <h3><?= e($exercise->name) ?></h3>
                <?php if ($exercise->description !== ''): ?>
                    <p><?= e($exercise->description) ?></p>
                <?php endif; ?>
            </div>
            <div class="exercise-actions">
                <button class="action-btn" type="button" title="Informácie" data-modal-open="exerciseDetail">
                    ⓘ
                </button>
                <button class="action-btn" type="button" title="Upraviť" data-modal-open="editExercise-<?= e((string)$exercise->id)?>">
                    ✎
                </button>
                <button
                        class="action-btn delete"
                        type="button"
                        title="Odstrániť"
                        data-modal-open="deleteExerciseModal-<?= e((string)$exercise->id) ?>">
                    ♜
                </button>
            </div>
        </article>
        <?php require __DIR__ . '/modals/_modal_delete_exercise.php'; ?>
        <?php require __DIR__ . '/modals/_modal_edit_exercise.php'; ?>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/modals/_modal_create_exercise.php'; ?>
<?php require __DIR__ . '/modals/_modal_read_exercise.php'; ?>
