<?php

/** @var \App\Models\Exercise $exercise */
/** @var \Framework\Support\LinkGenerator $link */
?>


<dialog class="modal" id="deleteExerciseModal-<?= e((string)$exercise->id) ?>">
   <div class="modal-header">
        <h2>
            Vymazat cvik
        </h2>
        <button type="button" class="modal-close" data-modal-close>
            &times;
        </button>
   </div>
    <form action="<?= $link->url('exercise.delete_exercise') ?>" method="POST">
        <input type="hidden" name="id" value="<?= e((string)$exercise->id) ?>">
        <div class="modal-body">
            <p>Ste si istý, že chcete vymazať tento cvik?</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="modal-button" data-modal-close>
                Zrušiť
            </button>
            <button type="submit" class="modal-button danger">
                Vymazať cvik
            </button>
        </div>
    </form>
</dialog>