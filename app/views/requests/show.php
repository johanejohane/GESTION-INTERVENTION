<?php /** @var array $request */ ?>
<p><a href="<?= e(url('/requests')) ?>">&larr; Retour à la liste</a></p>

<h1>Demande #<?= e($request['id']) ?> : <?= e($request['title']) ?></h1>

<dl class="details">
    <dt>Demandeur</dt>
    <dd><?= e($request['demandeur']) ?></dd>

    <dt>Technicien</dt>
    <dd><?= e($request['technicien'] ?? 'Non attribué') ?></dd>

    <dt>Catégorie</dt>
    <dd><?= e($request['category']) ?></dd>

    <dt>Priorité</dt>
    <dd><span class="badge badge-priority-<?= e($request['priority']) ?>"><?= e(priority_label($request['priority'])) ?></span></dd>

    <dt>Statut</dt>
    <dd><span class="badge badge-status-<?= e($request['status']) ?>"><?= e(status_label($request['status'])) ?></span></dd>

    <dt>Date de création</dt>
    <dd><?= e(format_date($request['created_at'])) ?></dd>

    <dt>Description</dt>
    <dd class="description"><?= e($request['description']) ?></dd>
</dl>