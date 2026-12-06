<?php /** @var array $requests */ ?>
<h1>Demandes d'intervention</h1>

<?php if (empty($requests)): ?>
    <div class="empty">Aucune demande d'intervention disponible.</div>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th scope="col">Numéro</th>
                    <th scope="col">Titre</th>
                    <th scope="col">Demandeur</th>
                    <th scope="col">Technicien</th>
                    <th scope="col">Priorité</th>
                    <th scope="col">Statut</th>
                    <th scope="col">Date</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $request): ?>
                    <tr>
                        <td>#<?= e($request['id']) ?></td>
                        <td><?= e($request['title']) ?></td>
                        <td><?= e($request['demandeur']) ?></td>
                        <td><?= e($request['technicien'] ?? 'Non attribué') ?></td>
                        <td><span class="badge badge-priority-<?= e($request['priority']) ?>"><?= e(priority_label($request['priority'])) ?></span></td>
                        <td><span class="badge badge-status-<?= e($request['status']) ?>"><?= e(status_label($request['status'])) ?></span></td>
                        <td><?= e(format_date($request['created_at'])) ?></td>
                        <td><a href="<?= e(url('/requests/' . $request['id'])) ?>">Voir</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>