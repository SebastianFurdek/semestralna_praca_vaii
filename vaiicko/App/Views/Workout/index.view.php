<?php

/** @var \App\Models\Workout[] $workouts */
/** @var \App\Models\WorkoutExercise[] $workoutExercises */
/** @var \Framework\Support\LinkGenerator $link */
?>

<div class="exercise-page-header">
    <h1 class="exercise-page-title">Tréningy</h1>
    <?php if ($user->isLoggedIn()): ?>
        <button
                type="button"
                class="add-exercise-button"
                data-modal-open="workoutModal">
            Pridať nový tréning
        </button>
    <?php endif; ?>
</div>

<div class="exercise-container">
    <?php if ($workouts === []): ?>
        <p>Zatiaľ nemáte uložené žiadne tréningy.</p>
    <?php endif; ?>

    <?php foreach ($workouts as $workout): ?>
        <article class="exercise-card">
            <div class="exercise-info">
                <h3><?= e($workout->name) ?></h3>
                <?php if ($workout->description !== null && $workout->description !== ''): ?>
                    <p><?= e($workout->description) ?></p>
                <?php endif; ?>
            </div>
            <div class="exercise-actions">
                <button class="action-btn" type="button" title="Informácie" data-modal-open="workoutDetail-<?= e((string)$workout->id) ?>">
                    ⓘ
                </button>
                <button class="action-btn" type="button" title="Upraviť" data-modal-open="editWorkout-<?= e((string)$workout->id) ?>">
                    ✎
                </button>
                <button
                        class="action-btn delete"
                        type="button"
                        title="Odstrániť"
                        data-modal-open="deleteWorkoutModal-<?= e((string)$workout->id) ?>">
                    ♜
                </button>
            </div>
        </article>



        <?php require __DIR__ . '/modals/_modal_delete_workout.php'; ?>
        <?php require __DIR__ . '/modals/_modal_edit_workout.php'; ?>
        <?php require __DIR__ . '/modals/_modal_read_workout.php'; ?>
        <?php require __DIR__ . '/modals/_modal_asign_exercise.php'; ?>
    <?php endforeach; ?>

    <?php foreach ($exercises as $exercise): ?>

        <div class="exercise-card">
            <div class="exercise-info">
                <h3><?= e($exercise->name) ?></h3>
                <?php if ($exercise->description !== null && $exercise->description !== ''): ?>
                    <p><?= e($exercise->description) ?></p>
                <?php endif; ?>
            </div>
        </div>

    <?php endforeach; ?>

    <?php foreach ($workoutExercises as $workoutExercise): ?>
        <div class="exercise-card">
            <div class="exercise-info">
                <p>Série: <?= e((string)$workoutExercise->series) ?></p>
                <p>Opakovania: <?= e((string)$workoutExercise->repetitions) ?></p>
                <p>Váha: <?= e((string)$workoutExercise->weight) ?> kg</p>
            </div>
        </div>
    <?php endforeach; ?>

</div>
<?php require __DIR__ . '/modals/_modal_create_workout.php'; ?>
