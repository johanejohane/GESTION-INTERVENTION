<?php
/**
 * @var string $heading
 * @var int    $step
 */
?>
<h1><?= e($heading) ?></h1>
<p class="muted">Cette page sera réalisée à l'étape <?= e($step) ?> de la liste de tâches.</p>
<p><a href="<?= e(url('/')) ?>">&larr; Retour à l'accueil</a></p>