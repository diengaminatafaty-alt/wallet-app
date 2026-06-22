<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Wallet;
use PDO;

class WalletRepository
{
    public function __construct(private PDO $pdo) {}

    public function findAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM wallets ORDER BY created_at DESC');
        $rows = $stmt->fetchAll();

        return array_map(fn($row) => $this->hydrate($row), $rows);
    }

    public function findById(int $id): ?Wallet
    {
        $stmt = $this->pdo->prepare('SELECT * FROM wallets WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ? $this->hydrate($row) : null;
    }

    public function save(Wallet $wallet): Wallet
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO wallets (owner, balance, created_at) VALUES (:owner, :balance, :created_at)'
        );
        $stmt->execute([
            ':owner'      => $wallet->getOwner(),
            ':balance'    => $wallet->getBalance(),
            ':created_at' => $wallet->getCreatedAt(),
        ]);

        return new Wallet(
            $wallet->getOwner(),
            $wallet->getBalance(),
            $wallet->getCreatedAt(),
            (int) $this->pdo->lastInsertId()
        );
    }

    public function updateBalance(Wallet $wallet): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE wallets SET balance = :balance WHERE id = :id'
        );
        $stmt->execute([
            ':balance' => $wallet->getBalance(),
            ':id'      => $wallet->getId(),
        ]);
    }

    private function hydrate(array $row): Wallet
    {
        return new Wallet(
            $row['owner'],
            (float) $row['balance'],
            $row['created_at'],
            (int) $row['id']
        );
    }
}
