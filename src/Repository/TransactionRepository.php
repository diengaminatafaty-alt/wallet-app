<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Transaction;
use PDO;

class TransactionRepository
{
    public function __construct(private PDO $pdo) {}

    public function findByWalletId(int $walletId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM transactions WHERE wallet_id = :wallet_id ORDER BY created_at DESC'
        );
        $stmt->execute([':wallet_id' => $walletId]);
        $rows = $stmt->fetchAll();

        return array_map(fn($row) => $this->hydrate($row), $rows);
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM transactions ORDER BY created_at DESC');
        $rows = $stmt->fetchAll();

        return array_map(fn($row) => $this->hydrate($row), $rows);
    }

    public function save(Transaction $transaction): Transaction
{
    try {
        $stmt = $this->pdo->prepare(
            'INSERT INTO transactions (wallet_id, type, amount, created_at)
             VALUES (:wallet_id, :type, :amount, :created_at)'
        );

        $stmt->execute([
            ':wallet_id'  => $transaction->getWalletId(),
            ':type'       => $transaction->getType(),
            ':amount'     => $transaction->getAmount(),
            ':created_at' => $transaction->getCreatedAt(),
        ]);
    } catch (\Throwable $e) {
        die($e->getMessage());
    }

    return new Transaction(
        $transaction->getWalletId(),
        $transaction->getType(),
        $transaction->getAmount(),
        $transaction->getCreatedAt(),
        (int) $this->pdo->lastInsertId()
    );
}

    private function hydrate(array $row): Transaction
    {
        return new Transaction(
            (int) $row['wallet_id'],
            $row['type'],
            (float) $row['amount'],
            $row['created_at'],
            (int) $row['id']
        );
    }
}
