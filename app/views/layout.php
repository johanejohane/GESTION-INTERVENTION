<?php
/**
 * Layout commun.
 *
 * @var string      $content  HTML de la vue
 * @var string      $title    Titre de la page
 * @var array|null  $user     Utilisateur connecté (id, nom, email, role) ou null
 * @var array       $flashes  Messages flash [['type' => ..., 'message' => ...]]
 */
use app\utils\Auth;

$appName = 'Gestion des interventions';
$flashLabels = ['success' => 'Succès', 'error' => 'Erreur', 'warning' => 'Attention', 'info' => 'Information'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title !== '' ? e($title) . ' · ' : '' ?><?= e($appName) ?></title>
    <link rel="stylesheet" href="<?= e(url('/assets/css/app.css')) ?>">
</head>
<body>
<a class="skip-link" href="#contenu">Aller au contenu</a>

<header class="site-header">
    <div class="wrapper header-inner">
        <a class="brand" href="<?= e(url('/')) ?>"><?= e($appName) ?></a>

        <nav aria-label="Navigation principale">
            <ul class="menu">
                <li><a href="<?= e(url('/')) ?>"<?= is_current('/') ? ' aria-current="page"' : '' ?>>Accueil</a></li>

                <?php if ($user): ?>
                    <li><a href="<?= e(url('/dashboard')) ?>"<?= is_current('/dashboard') ? ' aria-current="page"' : '' ?>>Tableau de bord</a></li>
                    <li><a href="<?= e(url('/requests')) ?>"<?= is_current('/requests') && !is_current('/requests/new') ? ' aria-current="page"' : '' ?>>Demandes</a></li>

                    <?php if (Auth::hasRole(Auth::ROLE_DEMANDEUR)): ?>
                        <li><a href="<?= e(url('/requests/new')) ?>"<?= is_current('/requests/new') ? ' aria-current="page"' : '' ?>>Nouvelle demande</a></li>
                    <?php endif; ?>

                    <?php if (Auth::hasRole(Auth::ROLE_ADMIN)): ?>
                        <li><a href="<?= e(url('/admin/users')) ?>"<?= is_current('/admin/users') ? ' aria-current="page"' : '' ?>>Utilisateurs</a></li>
                        <li><a href="<?= e(url('/admin/trash')) ?>"<?= is_current('/admin/trash') ? ' aria-current="page"' : '' ?>>Corbeille</a></li>
                    <?php endif; ?>

                    <li><a href="<?= e(url('/profile')) ?>"<?= is_current('/profile') ? ' aria-current="page"' : '' ?>>Profil</a></li>
                <?php else: ?>
                    <li><a href="<?= e(url('/login')) ?>"<?= is_current('/login') ? ' aria-current="page"' : '' ?>>Connexion</a></li>
                    <li><a href="<?= e(url('/register')) ?>"<?= is_current('/register') ? ' aria-current="page"' : '' ?>>Inscription</a></li>
                <?php endif; ?>
            </ul>
        </nav>

        <?php if ($user): ?>
            <form class="logout-form" method="post" action="<?= e(url('/logout')) ?>">
                <?= csrf_field() ?>
                <span class="user-info"><?= e($user['nom']) ?> (<?= e($user['role']) ?>)</span>
                <button type="submit" class="btn btn-small">Déconnexion</button>
            </form>
        <?php endif; ?>
    </div>
</header>

<main id="contenu" class="wrapper">
    <?php foreach ($flashes as $flash): ?>
        <?php $type = $flash['type'] ?? 'info'; ?>
        <div class="flash flash-<?= e($type) ?>" role="<?= $type === 'error' ? 'alert' : 'status' ?>">
            <strong><?= e($flashLabels[$type] ?? 'Information') ?> :</strong>
            <?= e($flash['message'] ?? '') ?>
        </div>
    <?php endforeach; ?>

    <?= $content ?>
</main>

<footer class="site-footer">
    <div class="wrapper">Application de gestion des demandes d'intervention</div>
</footer>
</body>
</html>