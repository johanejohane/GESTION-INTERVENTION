<?php
/**
 * @var array $old
 * @var array $errors
 */
?>
<div class="form-card">
    <h1>Connexion</h1>

    <?php if (isset($errors['general'])): ?>
        <div class="flash flash-error" role="alert"><strong>Erreur :</strong> <?= e($errors['general']) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('/login')) ?>" class="form">
        <?= csrf_field() ?>

        <div class="field">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>"
                   autocomplete="email" required autofocus>
        </div>

        <div class="field">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>
        </div>

        <button type="submit" class="btn">Se connecter</button>
    </form>

    <p class="form-links">
        <a href="<?= e(url('/forgot-password')) ?>">Mot de passe oublié ?</a><br>
        Pas encore de compte ? <a href="<?= e(url('/register')) ?>">Créer un compte</a>
    </p>
</div>