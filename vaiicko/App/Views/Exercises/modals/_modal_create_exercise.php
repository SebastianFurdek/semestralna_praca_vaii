<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
?>


<dialog class="modal" id="exerciseModal">

    <div class="modal-header">
        <h2>Nový cvik</h2>

        <button>
              <span>
                 +
              </span>
        </button>
    </div>

    <form action="<?= $link->url('exercise.create_exercise') ?>" method="post">
        <div class="modal-body">

            <div class="form-group">
                <label for="name">Názov cviku</label>
                <input type="text" id="name" name="name" maxlength="50" required>
            </div>

            <div class="form-group">
                <label for="description">Popis</label>
                <textarea id="description" name="description" maxlength="500"></textarea>
            </div>

        </div>

        <div class="modal-footer">
            <button type="button" class="modal-button" data-modal-close>
Zrušiť
            </button>

            <button type="submit" class="modal-button">
Uložiť cvik
</button>
        </div>

    </form>

</dialog>