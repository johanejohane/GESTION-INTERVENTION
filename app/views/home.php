<?php
use app\utils\Auth;

/** @var array|null $user */
?>
<h1>Gestion des demandes d'intervention</h1>

<?php if (!$user): ?>
    <p>Signalez une panne, suivez vos demandes et leur traitement par les techniciens.</p>
    <p>
        <a class="btn" href="<?= e(url('/login')) ?>">Se connecter</a>
        <a class="btn btn-secondary" href="<?= e(url('/register')) ?>">Créer un compte</a>
    </p>

<?php else: ?>
    <p>Bonjour <strong><?= e($user['nom']) ?></strong>.</p>

    <ul class="cards">
        <?php if (Auth::hasRole(Auth::ROLE_DEMANDEUR)): ?>
            <li><a href="<?= e(url('/requests/new')) ?>"><strong>Nouvelle demande</strong><br>Signaler un problème</a></li>
            <li><a href="<?= e(url('/requests')) ?>"><strong>Mes demandes</strong><br>Suivre l'avancement</a></li>
        <?php elseif (Auth::hasRole(Auth::ROLE_TECHNICIEN)): ?>
            <li><a href="<?= e(url('/requests')) ?>"><strong>Demandes</strong><br>Prendre en charge une intervention</a></li>
        <?php elseif (Auth::hasRole(Auth::ROLE_ADMIN)): ?>
            <li><a href="<?= e(url('/requests')) ?>"><strong>Toutes les demandes</strong><br>Superviser et attribuer</a></li>
            <li><a href="<?= e(url('/admin/users')) ?>"><strong>Utilisateurs</strong><br>Gérer les comptes</a></li>
            <li><a href="<?= e(url('/admin/trash')) ?>"><strong>Corbeille</strong><br>Restaurer une demande</a></li>
        <?php endif; ?>
        <li><a href="<?= e(url('/dashboard')) ?>"><strong>Tableau de bord</strong><br>Les chiffres clés</a></li>
        <li><a href="<?= e(url('/profile')) ?>"><strong>Mon profil</strong><br>Informations et préférences</a></li>
    </ul>
<?php endif; ?>