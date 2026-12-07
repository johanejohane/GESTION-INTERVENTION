<?php
/**
 * @var array       $old
 * @var array       $errors
 * @var string|null $devLink  Lien de test (développement uniquement)
 */
?>
<div class="form-card">
    <h1>Mot de passe oublié</h1>

    <?php if ($devLink): ?>
        <div class="flash flash-warning" role="status">
            <strong>Mode développement :</strong> aucun e-mail n'est envoyé.
            Lien de réinitialisation (valable 60 minutes) :<br>
            <a href="<?= e($devLink) ?>"><?= e($devLink) ?></a>
        </div>
    <?php endif; ?>

    <p>Saisissez votre adresse e-mail : si elle correspond à un compte, vous recevrez un lien pour choisir un nouveau mot de passe.</p>

    <form method="post" action="<?= e(url('/forgot-password')) ?>" class="form">
        <?= csrf_field() ?>

        <div class="field">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>"
                   autocomplete="email" required<?= field_attrs($errors, 'email') ?>>
            <?= field_error($errors, 'email') ?>
        </div>

        <button type="submit" class="btn">Envoyer le lien</button>
    </form>

    <p class="form-links"><a href="<?= e(url('/login')) ?>">&larr; Retour à la connexion</a></p>
</div>