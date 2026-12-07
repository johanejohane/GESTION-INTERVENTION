<?php /** @var string|null $message */ ?>
<h1>403 : Accès refusé</h1>
<p><?= e($message ?? "Vous n'avez pas l'autorisation d'accéder à cette page.") ?></p>
<p><a href="<?= e(url('/')) ?>">&larr; Retour à l'accueil</a></p>