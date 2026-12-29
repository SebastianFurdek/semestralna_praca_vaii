<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Support\View $view */

$view->setLayout('auth');
?>

<div class="container">
    <div class="row">
        <div class="col-sm-9 col-md-7 col-lg-5 mx-auto">
            <div class="card card-signin my-5">
                <div class="card-body">
                    <h5 class="card-title text-center">Registrácia</h5>
                    <div class="text-center text-danger mb-3"><?= e($message ?? null) ?></div>
                    <form method="post" action="<?= $link->url('auth.register') ?>">
                        <div class="mb-3">
                            <label for="first-name" class="form-label">Meno</label>
                            <input name="first_name" type="text" id="first-name" class="form-control"
                                   maxlength="50" autocomplete="given-name" required>
                        </div>
                        <div class="mb-3">
                            <label for="last-name" class="form-label">Priezvisko</label>
                            <input name="last_name" type="text" id="last-name" class="form-control"
                                   maxlength="50" autocomplete="family-name" required>
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">Používateľské meno</label>
                            <input name="username" type="text" id="username" class="form-control"
                                   minlength="3" maxlength="50" pattern="[A-Za-z0-9_]{3,50}" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail</label>
                            <input name="email" type="email" id="email" class="form-control" maxlength="50" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Heslo (aspoň 8 znakov)</label>
                            <input name="password" type="password" id="password" class="form-control"
                                   minlength="8" autocomplete="new-password" required>
                        </div>
                        <div class="mb-3">
                            <label for="password-confirmation" class="form-label">Potvrdenie hesla</label>
                            <input name="password_confirmation" type="password" id="password-confirmation"
                                   class="form-control" minlength="8" autocomplete="new-password" required>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-primary" type="submit">Vytvoriť účet</button>
                        </div>
                    </form>
                    <p class="text-center mt-3">Už máte účet? <a href="<?= $link->url('auth.login') ?>">Prihláste sa</a>.</p>
                </div>
            </div>
        </div>
    </div>
</div>
