<?php require __DIR__ . '/../layout/header.partial.php'; ?>

<style>
    .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem; }
    @media(max-width: 700px) { .grid { grid-template-columns: 1fr; } }

    .card {
        background: #fff;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 1px 4px rgba(0,0,0,.08);
    }
    .card h2 {
        font-size: 1.05rem;
        font-weight: 700;
        margin-bottom: 1.1rem;
        color: #16213e;
        border-bottom: 2px solid #e5e7eb;
        padding-bottom: .6rem;
    }

    label { display: block; font-size: .85rem; font-weight: 600; margin-bottom: .3rem; color: #374151; }

    input, select {
        width: 100%;
        padding: .55rem .8rem;
        border: 1.5px solid #d1d5db;
        border-radius: 7px;
        font-size: .95rem;
        margin-bottom: .9rem;
        transition: border-color .2s;
    }
    input:focus, select:focus { outline: none; border-color: #6366f1; }

    .btn {
        display: inline-block;
        padding: .6rem 1.3rem;
        border: none;
        border-radius: 7px;
        font-size: .9rem;
        font-weight: 600;
        cursor: pointer;
        transition: opacity .2s;
    }
    .btn:hover { opacity: .88; }
    .btn-primary  { background: #6366f1; color: #fff; }
    .btn-success  { background: #10b981; color: #fff; }
    .btn-danger   { background: #ef4444; color: #fff; }
    .btn-group    { display: flex; gap: .6rem; }

    /* Table */
    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: .9rem; }
    thead th {
        background: #f3f4f6;
        padding: .7rem 1rem;
        text-align: left;
        font-weight: 700;
        color: #374151;
    }
    tbody tr:nth-child(even) { background: #fafafa; }
    tbody td { padding: .65rem 1rem; border-bottom: 1px solid #e5e7eb; }

    .badge {
        display: inline-block;
        padding: .2rem .65rem;
        border-radius: 999px;
        font-size: .75rem;
        font-weight: 700;
    }
    .badge-depot   { background: #d1fae5; color: #065f46; }
    .badge-retrait { background: #fee2e2; color: #991b1b; }

    .balance { font-weight: 700; color: #6366f1; }
</style>

<?php if (!empty($success)): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<!-- ── Section 1 : Créer un portefeuille ── -->
<div class="grid">
    <div class="card">
        <h2>Créer un portefeuille</h2>
        <form method="POST" action="index.php?action=create">
            <label for="owner">Nom du propriétaire</label>
            <input type="text" id="owner" name="owner" placeholder="Ex : Alice" required>
            <button type="submit" class="btn btn-primary">Créer</button>
        </form>
    </div>

    <!-- ── Section 2 : Dépôt / Retrait ── -->
    <div class="card">
        <h2>Dépôt / Retrait</h2>

        <?php if (empty($wallets)): ?>
            <p style="color:#6b7280; font-size:.9rem;">Aucun portefeuille disponible. Créez-en un d'abord.</p>
        <?php else: ?>
            <form method="POST" action="index.php?action=deposit">
                <label for="wallet_deposit">Portefeuille</label>
                <select id="wallet_deposit" name="wallet_id">
                    <?php foreach ($wallets as $w): ?>
                        <option value="<?= $w->getId() ?>">
                            <?= htmlspecialchars($w->getOwner()) ?> — <?= number_format($w->getBalance(), 2) ?> FCFA
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="amount_deposit">Montant</label>
                <input type="number" id="amount_deposit" name="amount" min="1" step="0.01" placeholder="0.00" required>

                <div class="btn-group">
                    <button type="submit" class="btn btn-success">Déposer</button>
                </div>
            </form>

            <hr style="margin:1rem 0; border-color:#e5e7eb;">

            <form method="POST" action="index.php?action=withdraw">
                <label for="wallet_withdraw">Portefeuille</label>
                <select id="wallet_withdraw" name="wallet_id">
                    <?php foreach ($wallets as $w): ?>
                        <option value="<?= $w->getId() ?>">
                            <?= htmlspecialchars($w->getOwner()) ?> — <?= number_format($w->getBalance(), 2) ?> FCFA
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="amount_withdraw">Montant</label>
                <input type="number" id="amount_withdraw" name="amount" min="1" step="0.01" placeholder="0.00" required>

                <button type="submit" class="btn btn-danger">Retirer</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<!-- ── Section 3 : Liste des portefeuilles & transactions ── -->
<div class="card" style="margin-bottom:2rem;">
    <h2>Portefeuilles</h2>
    <?php if (empty($wallets)): ?>
        <p style="color:#6b7280;">Aucun portefeuille enregistré.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Propriétaire</th>
                        <th>Solde (FCFA)</th>
                        <th>Créé le</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($wallets as $w): ?>
                        <tr>
                            <td><?= $w->getId() ?></td>
                            <td><?= htmlspecialchars($w->getOwner()) ?></td>
                            <td class="balance"><?= number_format($w->getBalance(), 2) ?></td>
                            <td><?= htmlspecialchars($w->getCreatedAt()) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<div class="card">
    <h2>Historique des transactions</h2>
    <?php if (empty($transactions)): ?>
        <p style="color:#6b7280;">Aucune transaction enregistrée.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Wallet ID</th>
                        <th>Type</th>
                        <th>Montant (FCFA)</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $t): ?>
                        <tr>
                            <td><?= $t->getId() ?></td>
                            <td><?= $t->getWalletId() ?></td>
                            <td>
                                <span class="badge badge-<?= $t->getType() ?>">
                                    <?= strtoupper($t->getType()) ?>
                                </span>
                            </td>
                            <td><?= number_format($t->getAmount(), 2) ?></td>
                            <td><?= htmlspecialchars($t->getCreatedAt()) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.partial.php'; ?>
