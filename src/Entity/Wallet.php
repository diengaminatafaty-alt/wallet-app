<?php

declare(strict_types=1);

namespace App\Entity;

class Wallet
{
    private ?int    $id;
    private string  $owner;
    private float   $balance;
    private string  $createdAt;

    public function __construct(
        string $owner,
        float  $balance   = 0.0,
        string $createdAt = '',
        ?int   $id        = null
    ) {
        $this->owner     = $owner;
        $this->balance   = $balance;
        $this->createdAt = $createdAt ?: date('Y-m-d H:i:s');
        $this->id        = $id;
    }

    // --- Getters ---

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOwner(): string
    {
        return $this->owner;
    }

    public function getBalance(): float
    {
        return $this->balance;
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }

    // --- Setters ---

    public function setBalance(float $balance): void
    {
        $this->balance = $balance;
    }

    public function credit(float $amount): void
    {
        $this->balance += $amount;
    }

    public function debit(float $amount): void
    {
        if ($amount > $this->balance) {
            throw new \RuntimeException('Solde insuffisant.');
        }
        $this->balance -= $amount;
    }
}
