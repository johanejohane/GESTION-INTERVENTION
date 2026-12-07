<?php
/**
 * @var array $old
 * @var array $errors
 */
?>
<div class="form-card">
    <h1>Inscription</h1>

    <form method="post" action="<?= e(url('/register')) ?>" class="form">
        <?= csrf_field() ?>

        <div class="field">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="<?= e($old['nom'] ?? '') ?>"
                   autocomplete="name" required<?= field_attrs($errors, 'nom') ?>>
            <?= field_error($errors, 'nom') ?>
        </div>

        <div class="field">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>"
                   autocomplete="email" required<?= field_attrs($errors, 'email') ?>>
            <?= field_error($errors, 'email') ?>
        </div>

        <div class="field">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" autocomplete="new-password"
                   required aria-describedby="password-help"<?= isset($errors['password']) ? ' aria-invalid="true"' : '' ?>>
            <p class="help" id="password-help">8 caractères minimum, avec au moins une lettre et un chiffre.</p>
            <?= field_error($errors, 'password') ?>
        </div>

        <div class="field">
            <label for="password_confirmation">Confirmer le mot de passe</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   autocomplete="new-password" required<?= field_attrs($errors, 'password_confirmation') ?>>
            <?= field_error($errors, 'password_confirmation') ?>
        </div>

        <button type="submit" class="btn">Créer mon compte</button>
    </form>

    <p class="form-links">Déjà inscrit ? <a href="<?= e(url('/login')) ?>">Se connecter</a></p>
</div>