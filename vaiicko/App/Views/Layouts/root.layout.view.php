<?php

/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LevelUP</title>
    <link rel="stylesheet" href="<?= $link->asset('css/style.css') ?>">
    <script src="<?= $link->asset('js/script.js') ?>" defer></script>
</head>
<body>
<div class="app">
    <header class="topbar">
        <a class="brand" href="<?= $link->url('home.index') ?>">LevelUP</a>
        <?php if ($user->isLoggedIn()) { ?>
            <span><?= e($user->getName()) ?></span>
            <form method="post" action="<?= $link->url('auth.logout') ?>">
                <button class="button" type="submit">Odhlásiť sa</button>
            </form>
        <?php } else { ?>
            <a class="button" href="<?= $link->url('auth.login') ?>">Prihlásiť sa</a>
            <a class="button" href="<?= $link->url('auth.register') ?>">Registrácia</a>
        <?php } ?>
    </header>
    <div class="layout">
        <aside class="sidebar">
            <nav class="navigation" aria-label="Hlavná navigácia">
                <a class="navigation-link <?= $link->url('home.index') === ($_SERVER['REQUEST_URI'] ?? '') ? 'active' : '' ?>"
                   href="<?= $link->url('home.index') ?>">Dashboard</a>
                <a class="navigation-link <?= $link->url('home.exercises') === ($_SERVER['REQUEST_URI'] ?? '') ? 'active' : '' ?>"
                   href="<?= $link->url('home.exercises') ?>">Exercises</a>
                <a class="navigation-link <?= $link->url('home.trainingPlans') === ($_SERVER['REQUEST_URI'] ?? '') ? 'active' : '' ?>"
                   href="<?= $link->url('home.trainingPlans') ?>">Training Plans</a>
                <a class="navigation-link <?= $link->url('home.workouts') === ($_SERVER['REQUEST_URI'] ?? '') ? 'active' : '' ?>"
                   href="<?= $link->url('home.workouts') ?>">Workouts</a>
                <a class="navigation-link" href="<?= $link->url('home.index') ?>#workout-history">Workout History</a>
                <a class="navigation-link" href="<?= $link->url('home.index') ?>#body-measurements">Body Measurements</a>
                <a class="navigation-link settings-link" href="<?= $link->url('home.index') ?>#settings">Settings</a>
                <?php if ($user->isLoggedIn() && $user->getIdentity()?->getRole() === 'admin') { ?>
                    <a class="navigation-link" href="<?= $link->url('admin.index') ?>">Administrácia</a>
                <?php } ?>

            </nav>
        </aside>
        <main class="main-content">
            <?= $contentHTML ?>
        </main>
    </div>
</div>
</body>
</html>
