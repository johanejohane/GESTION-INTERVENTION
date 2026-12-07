<?php
/**
 * @var string $token
 * @var array  $errors
 */
?>
<div class="form-card">
    <h1>Nouveau mot de passe</h1>

    <form method="post" action="<?= e(url('/reset-password/' . $token)) ?>" class="form">
        <?= csrf_field() ?>

        <div class="field">
            <label for="password">Nouveau mot de passe</label>
            <input type="password" id="password" name="password" autocomplete="new-password"
                   required aria-describedby="password-help" autofocus<?= isset($errors['password']) ? ' aria-invalid="true"' : '' ?>>
            <p class="help" id="password-help">8 caractères minimum, avec au moins une lettre et un chiffre.</p>
            <?= field_error($errors, 'password') ?>
        </div>

        <div class="field">
            <label for="password_confirmation">Confirmer le mot de passe</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   autocomplete="new-password" required<?= field_attrs($errors, 'password_confirmation') ?>>
            <?= field_error($errors, 'password_confirmation') ?>
        </div>

        <button type="submit" class="btn">Enregistrer</button>
    </form>
</div>